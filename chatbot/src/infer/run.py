## src/infer/run.py (VERBOSE VERSION)
import sys
import os
import torch
# Import model SHARE dan RAG
from src.infer.share_models import BAM, SAM, LOM
from src.infer.rag_models import RAGRetriever
# Import Generator dan Utility
from src.call_models.qwen import LocalModelInference
from src.utils import get_two_best_gpus_real
# Import Prompt Templates
from src.prompts.for_infer import (
    initial_sql_prompt, 
    ft_sr_to_sql,
    system_prompt,
    rag_example_block
)

# --- KONFIGURASI PATH ---
BAM_MODEL_PATH = "models/bam"
SAM_MODEL_PATH = "models/sam"
LOM_MODEL_PATH = "models/lom"
GEN_MODEL_PATH = "../../models/Qwen3-32B"

# ============================================================
# Fungsi Helper untuk Print Tahapan
# ============================================================
def print_stage(stage_name, prompt=None, output=None, additional_info=None):
    """
    Menampilkan informasi detail setiap tahapan pipeline
    """
    separator = "=" * 80
    print(f"\n{separator}")
    print(f"STAGE: {stage_name}")
    print(separator)
    
    if additional_info:
        print(f"\nℹ️  {additional_info}")
    
    if prompt:
        print(f"\n{'─' * 80}")
        print("📝 INPUT PROMPT:")
        print(f"{'─' * 80}")
        print(prompt)
    
    if output:
        print(f"\n{'─' * 80}")
        print("✅ OUTPUT GENERATION:")
        print(f"{'─' * 80}")
        print(output)
    
    print(f"\n{separator}\n")


def initialize_system():
    print("LOG: Menginisialisasi Sistem Txt-to-SQL dengan Deteksi GPU...")
    
    # 1. Deteksi GPU Otomatis
    llm_device = "cuda:4"
    slm_device = "cuda:7"
    print(f"LOG: LLM menggunakan Device: {llm_device}")
    print(f"LOG: SLM menggunakan Device: {slm_device}")

    try:
        generator = LocalModelInference(GEN_MODEL_PATH, device=llm_device)
        
        models = {
            "generator": generator,
            "bam": BAM(BAM_MODEL_PATH, device=slm_device),
            "sam": SAM(SAM_MODEL_PATH, device=slm_device),
            "lom": LOM(LOM_MODEL_PATH, device=slm_device),
            "retriever": RAGRetriever()
        }
        print("LOG: Semua model berhasil dimuat ke memory.\n")
        return models, (llm_device, slm_device)
    except Exception as e:
        print(f"ERROR: Gagal memuat sistem. Detail: {e}")
        sys.exit(1)


def process_prompt(question, evidence, models):
    """
    Pipeline: RAG -> Generator (Init) -> SHARE -> Generator (Final)
    Dengan print detail di setiap tahapan
    """
    
    # ========================================
    # PHASE 0: RAG RETRIEVAL
    # ========================================
    print("\n🔍 Menjalankan RAG Retrieval (Question + Evidence Priority)...")
    
    rag_data = models['retriever'].retrieve(question, evidence)
    if rag_data is None:
        print("⚠️  WARNING: RAG tidak menemukan contoh relevan.")
        schema_context = "No schema found in RAG"
        col_desc = "No column description available"
        rag_block = ""
    else:
        print(f"✅ RAG menemukan contoh relevan (Source: {rag_data.get('question')[:50]}...)")
        schema_context = rag_data.get('sql', "No schema found")
        col_desc = rag_data.get('evidence', "No description")
        
        # Format RAG block
        rag_block = rag_example_block.format(
            rag_question=rag_data.get('question', ''),
            rag_evidence=rag_data.get('evidence', ''),
            rag_sql=rag_data.get('sql', '')
        )
        
        print_stage(
            "RAG RETRIEVAL RESULT",
            output=f"Similar Question: {rag_data.get('question', '')}\n"
                   f"Similar Evidence: {rag_data.get('evidence', '')}\n"
                   f"Similar SQL: {rag_data.get('sql', '')}"
        )

    # ========================================
    # PHASE 1: INITIAL SQL GENERATION
    # ========================================
    print("\n🚀 PHASE 1: Menghasilkan Initial SQL...")
    
    init_prompt = initial_sql_prompt.format(
        schema=schema_context,
        rag_block=rag_block,
        question=question,
        evidence=evidence
    )
    
    initial_sql = models['generator'].api_infer(init_prompt, system_prompt=system_prompt)
    
    print_stage(
        "1. INITIAL SQL GENERATION (Qwen 32B)",
        prompt=init_prompt,
        output=initial_sql,
        additional_info="Model: Qwen 32B | Tujuan: Generate SQL awal dengan bantuan RAG"
    )

    # ========================================
    # PHASE 2: BAM - SQL to Schema Reasoning
    # ========================================
    print("\n🔄 PHASE 2: Menjalankan BAM (SQL → Schema Reasoning)...")
    
    bam_out = models['bam'].sql2traj_single(initial_sql, schema_context)
    sr_initial = bam_out.get('response', "")
    
    print_stage(
        "2. BAM - SQL TO SCHEMA REASONING",
        prompt=bam_out.get('prompt', ''),
        output=sr_initial,
        additional_info="Model: BAM (Small) | Tujuan: Jelaskan reasoning pemilihan tabel/kolom"
    )

    # ========================================
    # PHASE 2.5: BAM - Masking (opsional, untuk SAM)
    # ========================================
    print("\n🎭 PHASE 2.5: Masking Schema Reasoning...")
    
    masked_out = models['bam'].mask_traj_single(sr_initial)
    sr_masked = masked_out.get('response', '')
    
    print_stage(
        "2.5. BAM - MASK SCHEMA REASONING",
        prompt=masked_out.get('prompt', ''),
        output=sr_masked,
        additional_info="Model: BAM (Small) | Tujuan: Mask semua nama tabel/kolom dengan [MASK]"
    )

    # ========================================
    # PHASE 3: SAM - Schema Augmentation
    # ========================================
    print("\n🔧 PHASE 3: Menjalankan SAM (Schema Augmentation)...")
    
    sam_out = models['sam'].schema_augment_single(
        full_schema=schema_context,
        highlighted_schema=schema_context,
        question=question,
        evidence=evidence,
        masked_sr=sr_masked
    )
    sr_augmented = sam_out.get('response', "")
    
    print_stage(
        "3. SAM - SCHEMA AUGMENTATION",
        prompt=sam_out.get('prompt', ''),
        output=sr_augmented,
        additional_info="Model: SAM (Small) | Tujuan: Fill [MASK] dengan tabel.kolom yang tepat"
    )

    # ========================================
    # PHASE 4: LOM - Logic Optimization
    # ========================================
    print("\n⚡ PHASE 4: Menjalankan LOM (Logic Optimization)...")
    
    lom_out = models['lom'].modify_traj_single(
        schema_text=schema_context,
        column_description=col_desc,
        question=question,
        evidence=evidence,
        sr_text=sr_augmented
    )
    final_reasoning = lom_out.get('response', "")
    
    print_stage(
        "4. LOM - LOGIC OPTIMIZATION",
        prompt=lom_out.get('prompt', ''),
        output=final_reasoning,
        additional_info="Model: LOM (Small) | Tujuan: Refine SR dengan column descriptions"
    )

    # ========================================
    # PHASE 5: FINAL SQL SYNTHESIS
    # ========================================
    print("\n🎯 PHASE 5: Menyusun Final SQL...")
    
    final_prompt = ft_sr_to_sql.format(
        schema=schema_context,
        fk_dic="{}",  # Placeholder, sesuaikan dengan data Anda
        column_description=col_desc,
        question=question,
        evidence=evidence,
        sr=final_reasoning
    )
    
    final_sql = models['generator'].api_infer(final_prompt, system_prompt=system_prompt)
    
    print_stage(
        "5. FINAL SQL GENERATION (Qwen 32B)",
        prompt=final_prompt,
        output=final_sql,
        additional_info="Model: Qwen 32B | Tujuan: Generate SQL optimal dengan refined reasoning"
    )
    
    return {
        "initial_sql": initial_sql,
        "bam_sr": sr_initial,
        "masked_sr": sr_masked,
        "sam_sr": sr_augmented,
        "lom_sr": final_reasoning,
        "final_sql": final_sql
    }


def main():
    system_models, (llm_device, slm_device) = initialize_system()

    print("\n" + "="*80)
    print(f"SISTEM TXT-TO-SQL LENGKAP (LLM: {llm_device}, SLM: {slm_device})")
    print("="*80 + "\n")

    while True:
        try:
            question = input("USER (Pertanyaan): ").strip()
            if not question or question.lower() in ['exit', 'quit']: 
                print("\n👋 Terima kasih! Sistem ditutup.")
                break
            
            evidence = input("USER (Evidence) [Opsional]: ").strip()

            print("\n" + "🔄 "*20)
            print("MEMULAI PIPELINE TEXT-TO-SQL")
            print("🔄 "*20)
            
            result = process_prompt(question, evidence, system_models)

            # Ringkasan Final
            print("\n" + "="*80)
            print("📊 RINGKASAN HASIL PIPELINE")
            print("="*80)
            print(f"\n1️⃣  INITIAL SQL:\n{result['initial_sql']}\n")
            print(f"2️⃣  BAM REASONING:\n{result['bam_sr']}\n")
            print(f"3️⃣  SAM AUGMENTED:\n{result['sam_sr']}\n")
            print(f"4️⃣  LOM REFINED:\n{result['lom_sr']}\n")
            print(f"5️⃣  FINAL SQL:\n{result['final_sql']}")
            print("="*80 + "\n")

        except KeyboardInterrupt:
            print("\n\n⚠️  Interrupted by user.")
            break
        except Exception as e:
            print(f"\n❌ ERROR: {e}\n")
            import traceback
            traceback.print_exc()


if __name__ == "__main__":
    main()