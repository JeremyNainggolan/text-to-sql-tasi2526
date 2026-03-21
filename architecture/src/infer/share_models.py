# src/infer/share_models.py
import sys
import os

BASE_DIR = os.getcwd()
sys.path.append(BASE_DIR)

import json
import re
import torch
from tqdm import tqdm
from transformers import AutoTokenizer, AutoModelForCausalLM
from src.prompts.for_infer import (
    sql2sr_user_prompt,
    mask_schema_user_prompt,
    fill_in_schema_user_prompt,
    sr2sr_user_prompt,
    system_prompt,
)


# ======================================================================
# BaseModel
# ======================================================================
class BaseModel:
    def __init__(self, data_config_path: str, model_path: str):
        self.data_config         = json.load(open(data_config_path, "r"))
        self.table_json_path     = os.path.join(BASE_DIR, self.data_config["dev_tables"])
        self.data_json_path      = os.path.join(BASE_DIR, self.data_config["dev_data"])
        self.column_meaning_path = os.path.join(BASE_DIR, self.data_config["dev_column_meaning"])
        self.db_dir              = os.path.join(BASE_DIR, self.data_config["dev_db_dir"])

        self.table_json          = json.load(open(self.table_json_path,     "r"))
        self.data_json           = json.load(open(self.data_json_path,      "r"))
        self.column_meaning_json = json.load(open(self.column_meaning_path, "r"))

        self.model_path = model_path
        self.tokenizer  = AutoTokenizer.from_pretrained(self.model_path)
        self.model      = AutoModelForCausalLM.from_pretrained(
            self.model_path,
            torch_dtype=torch.float16,
            device_map="auto",
        )

    # ------------------------------------------------------------------
    # Utilities
    # ------------------------------------------------------------------
    def re_keywords(self, input_text: str, keyword: str) -> str:
        match = re.search(rf"```{keyword}(.*?)```", input_text, re.DOTALL)
        return match.group(1).strip() if match else ""

    def get_column_table(self, question_info: dict, generated_sql: str) -> list:
        def find_table_for_column(table_column_list, column):
            return [tc for tc in table_column_list if tc[1] == column]

        db_id             = question_info["db_id"]
        table_info        = next(c for c in self.table_json if c["db_id"] == db_id)
        table_names_list  = table_info["table_names_original"]
        column_names_list = [
            [table_names_list[int(c[0])], c[1]]
            for c in table_info["column_names_original"][1:]
        ]
        pure_column_name_list = [i[1] for i in column_names_list]

        filtered_tables  = list({t for t in table_names_list if t in generated_sql})
        filtered_columns = list({c for c in pure_column_name_list if c in generated_sql})

        final_columns = []
        for col in filtered_columns:
            for tup in find_table_for_column(column_names_list, col):
                if tup[0] in filtered_tables:
                    final_columns.append(tup)
        return final_columns

    # ------------------------------------------------------------------
    # Single-item inference
    # ------------------------------------------------------------------
    def infer_single(
        self,
        prompt: str,
        system_prompt_text: str = None,
        max_token_length: int   = 8192,
        max_new_tokens: int     = 300,
    ) -> str:
        full_prompt = f"{system_prompt_text}\n{prompt}" if system_prompt_text else prompt

        inputs = self.tokenizer(
            full_prompt,
            return_tensors="pt",
            max_length=max_token_length,
            truncation=True,
        ).to(self.model.device)

        with torch.no_grad():
            outputs = self.model.generate(
                **inputs,
                max_new_tokens=max_new_tokens,
                temperature=0.0,
                top_p=1.0,
                pad_token_id=self.tokenizer.eos_token_id,
            )

        return self.tokenizer.decode(outputs[0], skip_special_tokens=True)


# ======================================================================
# BAM
# ======================================================================
class BAM(BaseModel):
    def __init__(self, data_config_path: str, model_path: str, generated_sqls: dict):
        super().__init__(data_config_path, model_path)
        self.generated_sqls = generated_sqls

    def sql2traj_single(self, idx: int, info: dict) -> dict:
        """SQL → Schema Reasoning untuk satu item."""
        sql      = self.generated_sqls[str(idx)].split("\t")[0].replace("\n", " ")
        schema   = self.get_column_table(info, sql)
        schema   = [f"{t}.{c}" for t, c in schema]
        prompt   = sql2sr_user_prompt.format(schema=schema, sql=sql)
        response = self.infer_single(prompt, system_prompt_text=system_prompt)
        return {"idx": idx, "prompt": prompt, "response": response}

    def mask_traj_single(self, idx: int, traj_item: dict) -> dict:
        """Mask Schema Reasoning untuk satu item."""
        sr       = self.re_keywords(traj_item["response"], "SR")
        prompt   = mask_schema_user_prompt.format(sr=sr)
        response = self.infer_single(prompt, system_prompt_text=system_prompt)
        return {"idx": idx, "prompt": prompt, "response": response}

    def run_sequential(self) -> tuple:
        """
        Jalankan sql2traj + mask_traj secara sequential per item.
        Return: (traj_list, masked_traj_list) — tidak ada penyimpanan file.
        """
        traj_list, masked_traj_list = [], []
        for idx, info in enumerate(tqdm(self.data_json, desc="BAM")):
            traj_item   = self.sql2traj_single(idx, info)
            masked_item = self.mask_traj_single(idx, traj_item)
            traj_list.append(traj_item)
            masked_traj_list.append(masked_item)
        return traj_list, masked_traj_list


# ======================================================================
# SAM
# ======================================================================
class SAM(BaseModel):
    def __init__(self, data_config_path: str, model_path: str, generated_sqls: dict):
        super().__init__(data_config_path, model_path)
        self.generated_sqls = generated_sqls

    # -- Schema helpers ------------------------------------------------
    def _generate_schema_for_db(self, db_info: dict) -> str:
        otn_list    = db_info["table_names_original"]
        otn_idx_dic = dict(enumerate(otn_list))
        otn_ocn_dic = {i: [] for i in range(len(otn_list))}

        for t_idx, ocn in db_info["column_names_original"][1:]:
            otn     = otn_idx_dic[t_idx]
            otn_fmt = f"`{otn}`" if " " in otn else otn
            ocn_fmt = f"`{ocn}`" if " " in ocn else ocn
            otn_ocn_dic[t_idx].append(f"{otn_fmt}.{ocn_fmt}")

        return "\n\n".join(
            f"### Table: {otn_idx_dic[t_idx]}\n{cols}"
            for t_idx, cols in otn_ocn_dic.items()
        )

    def _generate_schema(self) -> dict:
        return {db["db_id"]: self._generate_schema_for_db(db) for db in self.table_json}

    def _compare_schema(self, question_info: dict, generated_sql: str) -> tuple:
        gold = self.get_column_table(question_info, question_info["SQL"])
        gold = [f"{t}.{c}" for t, c in gold]
        gen  = self.get_column_table(question_info, generated_sql)
        gen  = [f"{t}.{c}" for t, c in gen]
        return gold, gen

    # -- Metrics -------------------------------------------------------
    def _compute_ex(self, ground_truth: list, sl_res: list) -> float:
        correct = sum(1 for i, tc in enumerate(ground_truth) if all(x in sl_res[i] for x in tc))
        return correct / len(ground_truth)

    def _compute_recall(self, ground_truth: list, sl_res: list) -> float:
        recalls = [
            sum(1 for ct in tc if ct in sl_res[i]) / len(tc) if tc else 0
            for i, tc in enumerate(ground_truth)
        ]
        return sum(recalls) / len(recalls)

    def _compute_precision(self, ground_truth: list, sl_res: list) -> float:
        precisions = [
            sum(1 for ct in sl_res[i] if ct in ground_truth[i]) / len(sl_res[i])
            if sl_res[i] else 1
            for i in range(len(ground_truth))
        ]
        return sum(precisions) / len(precisions)

    def compute_metrics(self, ground_truth: list, sl_res: list):
        ex        = self._compute_ex(ground_truth, sl_res)
        recall    = self._compute_recall(ground_truth, sl_res)
        precision = self._compute_precision(ground_truth, sl_res)
        f1        = 2 * precision * recall / (precision + recall) if (precision + recall) else 0
        print(f"  ex: {ex:.4f} | recall: {recall:.4f} | precision: {precision:.4f} | f1: {f1:.4f}")

    # -- Per-item augmentation -----------------------------------------
    def schema_augment_single(
        self, idx: int, info: dict, masked_item: dict, schema_dic: dict
    ) -> dict:
        masked_sr          = self.re_keywords(masked_item["response"], "SR")
        highlighted_schema = self.get_column_table(info, self.generated_sqls[str(idx)])
        prompt             = fill_in_schema_user_prompt.format(
            schema=schema_dic[info["db_id"]],
            highlighted_schema=highlighted_schema,
            question=info["question"],
            evidence=info["evidence"],
            masked_sr=masked_sr,
        )
        response = self.infer_single(prompt, system_prompt_text=system_prompt)
        return {"idx": idx, "prompt": prompt, "response": response}

    def run_sequential(self, masked_traj_list: list) -> tuple:
        """
        Jalankan schema augmentation secara sequential per item.
        Return: (augmented_schema_dict, augmented_list) — tidak ada penyimpanan file.
        """
        schema_dic                         = self._generate_schema()
        gold_list, before_list, after_list = [], [], []
        augmented_list                     = []

        for idx, info in enumerate(tqdm(self.data_json, desc="SAM")):
            aug_item = self.schema_augment_single(idx, info, masked_traj_list[idx], schema_dic)
            augmented_list.append(aug_item)

            gold, before = self._compare_schema(info, self.generated_sqls[str(idx)])
            _, after     = self._compare_schema(info, aug_item["response"])
            gold_list.append(gold)
            before_list.append(before)
            after_list.append(after)

        print("=== Schema Metrics Before Augmentation ===")
        self.compute_metrics(gold_list, before_list)

        final_schema_list = [
            list(set(before_list[i] + after_list[i])) for i in range(len(before_list))
        ]
        print("=== Schema Metrics After Augmentation ===")
        self.compute_metrics(gold_list, final_schema_list)

        augmented_schema = {str(i): s for i, s in enumerate(final_schema_list)}
        return augmented_schema, augmented_list


# ======================================================================
# LOM
# ======================================================================
class LOM(BaseModel):
    def __init__(self, data_config_path: str, model_path: str, generated_sqls: dict):
        super().__init__(data_config_path, model_path)
        self.generated_sqls = generated_sqls

    def _get_column_meanings(self, question_info: dict, schema: list) -> str:
        db_id       = question_info["db_id"]
        desc_prompt = ""
        for table, column in schema:
            try:
                meaning = self.column_meaning_json[f"{db_id}|{table}|{column}"]
                meaning = meaning[1:] if meaning.startswith("#") else meaning
                t_fmt   = f"`{table}`"  if " " in table  else table
                c_fmt   = f"`{column}`" if " " in column else column
                desc_prompt += f"# {t_fmt}.{c_fmt}: {meaning}\n"
            except KeyError:
                continue
        return desc_prompt

    def _schema_s2t(self, schema_list: list) -> list:
        result = []
        for entry in schema_list:
            table, column = entry.split(".")
            result.append([table.replace("`", ""), column.replace("`", "")])
        return result

    def modify_traj_single(
        self, idx: int, info: dict, augmented_schema: dict, traj_item: dict
    ) -> dict:
        aug_schema       = augmented_schema[str(idx)]
        processed_schema = self._schema_s2t(aug_schema)
        schema           = [f"{t}.{c}" for t, c in processed_schema]
        gen_sr           = self.re_keywords(traj_item["response"], "SR")
        col_desc         = self._get_column_meanings(info, processed_schema)
        prompt           = sr2sr_user_prompt.format(
            schema=schema,
            column_description=col_desc,
            question=info["question"],
            evidence=info["evidence"],
            sr=gen_sr,
        )
        response = self.infer_single(prompt, system_prompt_text=system_prompt)
        return {"idx": idx, "prompt": prompt, "response": response}

    def run_sequential(self, augmented_schema: dict, traj_list: list) -> list:
        """
        Jalankan trajectory modification secara sequential per item.
        Return: lom_traj_list — tidak ada penyimpanan file.
        """
        results = []
        for idx, info in enumerate(tqdm(self.data_json, desc="LOM")):
            item = self.modify_traj_single(idx, info, augmented_schema, traj_list[idx])
            results.append(item)
        return results