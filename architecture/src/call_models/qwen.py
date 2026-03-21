# src/call_models/qwen.py

import torch
import tqdm
from transformers import AutoModelForCausalLM, AutoTokenizer

class LocalModelInference:
    def __init__(self, model_path, device="cuda"):
        self.device = torch.device(device)
        print(f"Loading local model: {model_path}")
        self.tokenizer = AutoTokenizer.from_pretrained(
            model_path, trust_remote_code=True
        )
        self.model = AutoModelForCausalLM.from_pretrained(
            model_path, torch_dtype=torch.bfloat16, trust_remote_code=True
        ).to(self.device)
        self.model.eval()
        print("Model loaded successfully.")

_model_instance = None

def get_model(model_path="../../models/Qwen3-32B"):
    global _model_instance
    if _model_instance is None:
        _model_instance = LocalModelInference(model_path)
    return _model_instance

def api_infer(
    prompt_jsonl,
    max_token_length=32768, 
    temperature=0.6,          
    top_p=0.95,               
    top_k=20,                 
    min_p=0.0,                
    frequency_penalty=0.0,
    presence_penalty=0.0,     
    stop=None,
    return_format="",
):
    model_instance = get_model()
    model = model_instance.model
    tokenizer = model_instance.tokenizer
    
    prompts = [content['prompt'] for content in prompt_jsonl]
        
    results = []
    for prompt_text in tqdm.tqdm(prompts):
        messages = [
            {"role": "system", "content": "You are a helpful assistant."},
            {"role": "user", "content": prompt_text}
        ]
        
        text = tokenizer.apply_chat_template(
            messages,
            tokenize=False,
            add_generation_prompt=True
        )
        
        model_inputs = tokenizer([text], return_tensors="pt").to(model_instance.device)
        
        with torch.no_grad():
            generated_ids = model.generate(
                **model_inputs,
                max_new_tokens=max_token_length,
                temperature=temperature,
                top_p=top_p,
                top_k=top_k,
                min_p=min_p,
                do_sample=True, 
                repetition_penalty=1.0 + (presence_penalty / 10.0)
            )
        
        generated_ids = [
            output_ids[len(input_ids):] for input_ids, output_ids in zip(model_inputs.input_ids, generated_ids)
        ]
        response = tokenizer.batch_decode(generated_ids, skip_special_tokens=True)
        
        results.append({
            "prompt": prompt_text,
            "response": response
        })
        
    return results