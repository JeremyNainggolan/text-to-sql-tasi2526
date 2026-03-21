# run.py
import os
import sys
import json
import argparse
import re
import time
from tqdm import tqdm
from dataclasses import dataclass, asdict

BASE_DIR = os.getcwd()
sys.path.append(BASE_DIR)

from src.infer.share_models import BAM, SAM, LOM
from src.call_models.qwen import api_infer
from src.infer.rag_models import RAGRetriever
from src.utils import re_keywords, generate_pk_fk
from src.prompts.for_infer import (
    ft_sr_to_sql,
    initial_sql_prompt,
    rag_example_block,
    system_prompt,
)


# ======================================================================
# Latency Metrics
# ======================================================================
@dataclass
class LatencyMetrics:
    n_samples:       int   = 0

    # Waktu per stage (detik)
    t_rag:           float = 0.0   # RAG retrieval
    t_init_sql:      float = 0.0   # Qwen initial SQL generation
    t_bam:           float = 0.0   # BAM (sql2traj + mask_traj)
    t_sam:           float = 0.0   # SAM (schema augmentation)
    t_lom:           float = 0.0   # LOM (trajectory modification)
    t_final_sql:     float = 0.0   # Qwen final SQL generation

    # Derived metrics — dihitung oleh compute()
    t_total:         float = 0.0
    t_share:         float = 0.0   # overhead SHARE = BAM + SAM + LOM
    t_avg:           float = 0.0   # rata-rata per sampel
    throughput:      float = 0.0   # sampel / detik

    # Latency ratio per stage (%)
    ratio_rag:       float = 0.0
    ratio_init_sql:  float = 0.0
    ratio_bam:       float = 0.0
    ratio_sam:       float = 0.0
    ratio_lom:       float = 0.0
    ratio_final_sql: float = 0.0
    ratio_share:     float = 0.0

    # Per-sample averages (detik/sampel)
    avg_rag:         float = 0.0
    avg_init_sql:    float = 0.0
    avg_bam:         float = 0.0
    avg_sam:         float = 0.0
    avg_lom:         float = 0.0
    avg_final_sql:   float = 0.0

    def compute(self):
        n = self.n_samples if self.n_samples > 0 else 1

        self.t_total    = (
            self.t_rag     + self.t_init_sql +
            self.t_bam     + self.t_sam      +
            self.t_lom     + self.t_final_sql
        )
        self.t_share    = self.t_bam + self.t_sam + self.t_lom
        self.t_avg      = self.t_total / n
        self.throughput = n / self.t_total if self.t_total > 0 else 0.0

        # Latency ratio per stage (%)
        self.ratio_rag       = self.t_rag       / self.t_total * 100
        self.ratio_init_sql  = self.t_init_sql  / self.t_total * 100
        self.ratio_bam       = self.t_bam       / self.t_total * 100
        self.ratio_sam       = self.t_sam       / self.t_total * 100
        self.ratio_lom       = self.t_lom       / self.t_total * 100
        self.ratio_final_sql = self.t_final_sql / self.t_total * 100
        self.ratio_share     = self.t_share     / self.t_total * 100

        # Per-sample averages
        self.avg_rag       = self.t_rag       / n
        self.avg_init_sql  = self.t_init_sql  / n
        self.avg_bam       = self.t_bam       / n
        self.avg_sam       = self.t_sam       / n
        self.avg_lom       = self.t_lom       / n
        self.avg_final_sql = self.t_final_sql / n

    def print_summary(self):
        sep = "=" * 65
        print(f"\n{sep}")
        print("  INFERENCE LATENCY METRICS")
        print(sep)
        print(f"  Total samples          : {self.n_samples}")
        print(f"  Total time (T_total)   : {self.t_total:.2f}s")
        print(f"  Avg per sample (T_avg) : {self.t_avg:.4f}s/sample")
        print(f"  Throughput             : {self.throughput:.4f} samples/s")
        print(f"\n  {'Stage':<24} {'Time(s)':>8}  {'Avg/sample':>11}  {'Ratio':>7}")
        print(f"  {'-'*56}")
        print(f"  {'RAG Retrieval':<24} {self.t_rag:>8.2f}  {self.avg_rag:>10.4f}s  {self.ratio_rag:>6.2f}%")
        print(f"  {'Init SQL Gen (Qwen)':<24} {self.t_init_sql:>8.2f}  {self.avg_init_sql:>10.4f}s  {self.ratio_init_sql:>6.2f}%")
        print(f"  {'BAM':<24} {self.t_bam:>8.2f}  {self.avg_bam:>10.4f}s  {self.ratio_bam:>6.2f}%")
        print(f"  {'SAM':<24} {self.t_sam:>8.2f}  {self.avg_sam:>10.4f}s  {self.ratio_sam:>6.2f}%")
        print(f"  {'LOM':<24} {self.t_lom:>8.2f}  {self.avg_lom:>10.4f}s  {self.ratio_lom:>6.2f}%")
        print(f"  {'Final SQL Gen (Qwen)':<24} {self.t_final_sql:>8.2f}  {self.avg_final_sql:>10.4f}s  {self.ratio_final_sql:>6.2f}%")
        print(f"  {'-'*56}")
        print(f"  {'SHARE Overhead (B+S+L)':<24} {self.t_share:>8.2f}  {'':>11}   {self.ratio_share:>6.2f}%")
        print(f"  {'TOTAL':<24} {self.t_total:>8.2f}")
        print(sep)


# ======================================================================
# Helpers
# ======================================================================
def postprocess_sql(raw_output, db_id: str) -> str:
    """Ekstrak SQL bersih dari output Qwen, tambahkan db_id suffix."""
    text = raw_output[0] if isinstance(raw_output, list) else raw_output

    for pattern in [
        r"```sqlite(.*?)```",
        r"```sql(.*?)```",
        r"```(.*?)```",
    ]:
        match = re.search(pattern, text, re.DOTALL | re.IGNORECASE)
        if match:
            sql = match.group(1).strip()
            break
    else:
        m   = re.search(r"(SELECT\s.+)", text, re.DOTALL | re.IGNORECASE)
        sql = m.group(1).strip() if m else text.strip()

    return f"{sql}\t----- bird -----\t{db_id}"


def get_column_meanings(
    question_info: dict,
    related_columns: list,
    column_meaning_json: dict,
) -> str:
    desc_prompt = ""
    db_id       = question_info["db_id"]
    for entry in related_columns:
        table, column = entry.split(".")
        table  = table.replace("`", "")
        column = column.replace("`", "")
        try:
            meaning = column_meaning_json[f"{db_id}|{table}|{column}"]
            meaning = meaning[1:] if meaning.startswith("#") else meaning
            t_fmt   = f"`{table}`"  if " " in table  else table
            c_fmt   = f"`{column}`" if " " in column else column
            desc_prompt += f"# {t_fmt}.{c_fmt}: {meaning}\n"
        except KeyError:
            continue
    return desc_prompt


def schema_s2t(schema_list: list) -> list:
    result = []
    for entry in schema_list:
        table, column = entry.split(".")
        t_fmt = f"`{table}`"  if " " in table  else table
        c_fmt = f"`{column}`" if " " in column else column
        result.append([t_fmt, c_fmt])
    return result


def filter_schema(aug_schema_item: list, question: str, evidence: str) -> list:
    """
    Filter kolom dari aug_schema_item hanya yang relevan dengan question + evidence.
    Kolom ID/key selalu dipertahankan sebagai join key.
    Fallback: jika tidak ada yang lolos, kembalikan semua kolom.
    """
    question_tokens = set(
        re.sub(r"[^a-zA-Z0-9\s]", "", (question + " " + evidence).lower()).split()
    )
    filtered = []
    for entry in aug_schema_item:
        # entry format: "table.column" atau "`table`.`column`"
        parts      = entry.split(".")
        col_clean  = parts[-1].replace("`", "").lower()
        col_tokens = set(re.sub(r"[^a-zA-Z0-9\s]", "", col_clean).split())
        is_id_col  = any(k in col_clean for k in ["id", "code", "cds", "key", "num"])
        is_relevant = bool(col_tokens & question_tokens)
        if is_id_col or is_relevant:
            filtered.append(entry)

    # Fallback: jika tidak ada kolom yang lolos filter, kembalikan semua
    return filtered if filtered else aug_schema_item


# ======================================================================
# Main pipeline
# ======================================================================
def run_pipeline(args):
    # Output dir — debug pakai subfolder tersendiri
    output_dir = os.path.join(args.output_dir, "debug") if args.debug else args.output_dir
    os.makedirs(output_dir, exist_ok=True)

    final_sql_path    = os.path.join(output_dir, "final_sql.json")
    latency_json_path = os.path.join(output_dir, "latency_metrics.json")

    # -- Load data ---------------------------------------------------
    data_config = json.load(open(args.data_config_path, "r"))
    data_json   = json.load(open(os.path.join(BASE_DIR, data_config["dev_data"]),   "r"))
    table_json  = json.load(open(os.path.join(BASE_DIR, data_config["dev_tables"]), "r"))

    if args.debug:
        data_json = data_json[:args.debug_size]
        print("\n" + "!"*65)
        print(f"  DEBUG MODE — hanya memproses {args.debug_size} sampel pertama")
        print("!"*65)

    metrics           = LatencyMetrics()
    metrics.n_samples = len(data_json)
    table_dic         = {t["db_id"]: t for t in table_json}

    # ================================================================
    # Load semua model SEKALI di luar loop
    # ================================================================
    print("\n" + "="*65)
    print("  Loading models...")
    print("="*65)

    bam = BAM(args.data_config_path, args.bam_model_path, generated_sqls={})
    print("  ✓ BAM loaded")
    sam = SAM(args.data_config_path, args.sam_model_path, generated_sqls={})
    print("  ✓ SAM loaded")
    lom = LOM(args.data_config_path, args.lom_model_path, generated_sqls={})
    print("  ✓ LOM loaded")

    retriever           = RAGRetriever()
    column_meaning_json = lom.column_meaning_json

    # Pre-generate schema_dic untuk SAM (cache — tidak perlu ulang tiap item)
    schema_dic = sam._generate_schema()

    print("  ✓ RAGRetriever loaded")
    print("  ✓ Schema dictionary cached")
    print(f"\n  Semua model siap. Total data: {metrics.n_samples} item\n")

    # ================================================================
    # Loop utama — sequential per item, progress per stage
    # ================================================================
    print("="*65)
    print("  PIPELINE: Sequential per item")
    print("="*65)

    final_sqls: dict = {}

    with tqdm(
        total=metrics.n_samples,
        desc="Pipeline",
        bar_format="{l_bar}{bar}| {n_fmt}/{total_fmt} [{elapsed}<{remaining}] {postfix}",
    ) as pbar:

        for idx, info in enumerate(data_json):

            db_id    = info["db_id"]
            question = info["question"]
            evidence = info.get("evidence", "")
            tbl      = table_dic[db_id]

            tnames     = tbl["table_names_original"]
            cols       = tbl["column_names_original"][1:]
            schema_str = "\n".join(f"{tnames[t_idx]}.{col}" for t_idx, col in cols)

            # --------------------------------------------------------
            # Stage 1/6 — RAG retrieval
            # --------------------------------------------------------
            pbar.set_postfix({"item": f"{idx+1}/{metrics.n_samples}", "stage": "1/6 RAG"})

            t0         = time.time()
            rag_result = retriever.retrieve(question)
            metrics.t_rag += time.time() - t0

            rag_block = rag_example_block.format(
                rag_question=rag_result["question"],
                rag_evidence=rag_result.get("evidence") or "-",
                rag_sql=rag_result["sql"],
            ) if rag_result else ""

            # --------------------------------------------------------
            # Stage 2/6 — Initial SQL generation via Qwen
            # --------------------------------------------------------
            pbar.set_postfix({"item": f"{idx+1}/{metrics.n_samples}", "stage": "2/6 Init SQL"})

            init_prompt = initial_sql_prompt.format(
                schema=schema_str,
                evidence=evidence,
                question=question,
                rag_block=rag_block,
            )

            t0              = time.time()
            raw_init        = api_infer(prompt_jsonl=[{"idx": idx, "prompt": init_prompt}])
            metrics.t_init_sql += time.time() - t0

            generated_sql   = postprocess_sql(raw_init[0]["response"], db_id)

            # Inject ke semua model
            bam.generated_sqls[str(idx)] = generated_sql
            sam.generated_sqls[str(idx)] = generated_sql
            lom.generated_sqls[str(idx)] = generated_sql

            # --------------------------------------------------------
            # Stage 3/6 — BAM (sql2traj + mask_traj)
            # --------------------------------------------------------
            pbar.set_postfix({"item": f"{idx+1}/{metrics.n_samples}", "stage": "3/6 BAM"})

            t0          = time.time()
            traj_item   = bam.sql2traj_single(idx, info)
            masked_item = bam.mask_traj_single(idx, traj_item)
            metrics.t_bam += time.time() - t0

            # --------------------------------------------------------
            # Stage 4/6 — SAM (schema augmentation)
            # --------------------------------------------------------
            pbar.set_postfix({"item": f"{idx+1}/{metrics.n_samples}", "stage": "4/6 SAM"})

            t0       = time.time()
            aug_item = sam.schema_augment_single(idx, info, masked_item, schema_dic)
            metrics.t_sam += time.time() - t0

            _, before       = sam._compare_schema(info, generated_sql)
            _, after        = sam._compare_schema(info, aug_item["response"])
            aug_schema_item = list(set(before + after))
            augmented_schema_single = {str(idx): aug_schema_item}

            # --------------------------------------------------------
            # Stage 5/6 — LOM (trajectory modification)
            # --------------------------------------------------------
            pbar.set_postfix({"item": f"{idx+1}/{metrics.n_samples}", "stage": "5/6 LOM"})

            t0       = time.time()
            lom_item = lom.modify_traj_single(idx, info, augmented_schema_single, traj_item)
            metrics.t_lom += time.time() - t0

            # --------------------------------------------------------
            # Stage 6/6 — Final SQL generation via Qwen
            # --------------------------------------------------------
            pbar.set_postfix({"item": f"{idx+1}/{metrics.n_samples}", "stage": "6/6 Final SQL"})

            processed_schema   = schema_s2t(filter_schema(aug_schema_item, question, evidence))
            schema             = [f"{t}.{c}" for t, c in processed_schema]
            _, fk_dict         = generate_pk_fk(info, table_json)
            column_description = get_column_meanings(info, [f"{t}.{c}" for t, c in processed_schema], column_meaning_json)
            traj               = re_keywords(lom_item["response"], "SR")

            final_prompt = ft_sr_to_sql.format(
                schema=schema,
                fk_dic=fk_dict,
                column_description=column_description,
                question=question,
                evidence=evidence,
                sr=traj,
            )

            t0              = time.time()
            raw_final       = api_infer(prompt_jsonl=[{"idx": idx, "prompt": final_prompt}])
            metrics.t_final_sql += time.time() - t0

            final_sqls[idx] = postprocess_sql(raw_final[0]["response"], db_id)

            # --------------------------------------------------------
            # Item selesai — update progress bar
            # --------------------------------------------------------
            pbar.set_postfix({"item": f"{idx+1}/{metrics.n_samples}", "stage": "done ✓"})
            pbar.update(1)

    # ================================================================
    # Simpan final SQL
    # ================================================================
    json.dump(final_sqls, open(final_sql_path, "w"), indent=4)
    print(f"\n✓ Final SQLs saved → {final_sql_path}")

    # ================================================================
    # Hitung & tampilkan latency metrics
    # ================================================================
    metrics.compute()
    metrics.print_summary()

    json.dump(asdict(metrics), open(latency_json_path, "w"), indent=4)
    print(f"✓ Latency metrics saved → {latency_json_path}")
    print("\n🎉 Pipeline selesai!")


# ======================================================================
# Entry point
# ======================================================================
def parse_args():
    parser = argparse.ArgumentParser(description="Sequential Text-to-SQL Pipeline")
    parser.add_argument("--data_config_path", required=True,        help="Path ke data_config.json")
    parser.add_argument("--bam_model_path",   required=True,        help="Path ke model BAM")
    parser.add_argument("--sam_model_path",   required=True,        help="Path ke model SAM")
    parser.add_argument("--lom_model_path",   required=True,        help="Path ke model LOM")
    parser.add_argument("--output_dir",       default="outputs",    help="Direktori output")
    parser.add_argument("--debug",            action="store_true",  help="Jalankan pipeline hanya N sampel")
    parser.add_argument("--debug_size",       type=int, default=3,  help="Jumlah sampel debug (default: 3)")
    return parser.parse_args()


if __name__ == "__main__":
    opt = parse_args()
    run_pipeline(opt)