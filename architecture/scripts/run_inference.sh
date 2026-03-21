CUDA_VISIBLE_DEVICES=6 python ./src/infer/run.py \
  --data_config_path configs/data_config.json \
  --bam_model_path   models/bam \
  --sam_model_path   models/sam \
  --lom_model_path   models/lom \
  --output_dir       outputs/experiment_01 