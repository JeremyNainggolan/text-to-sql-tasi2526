import re
import torch
from transformers import AutoModelForCausalLM, AutoTokenizer

class LocalModelInference:
    def __init__(self, model_path, device="cuda:0"):
        self.device = torch.device(device)
        print(f"\n🔹 Loading Qwen Generator Model...")
        print(f"  📁 Path: {model_path}")
        print(f"  🖥️  Device: {device}")
        
        self.tokenizer = AutoTokenizer.from_pretrained(
            model_path, trust_remote_code=True
        )
        self.model = AutoModelForCausalLM.from_pretrained(
            model_path,
            dtype=torch.bfloat16,
            trust_remote_code=True
        ).to(self.device)

        self.model.eval()
        print(f"  ✅ Qwen model loaded successfully\n")

    def api_infer(
        self,
        prompt,
        system_prompt="You are a helpful assistant. DO NOT include any reasoning or <think> tags. Only return the final answer.",
        max_token_length=2048,
        temperature=0.7,
        top_p=0.8,
        top_k=20,
        min_p=0.0,
        frequency_penalty=0.0,
        presence_penalty=0.0,
        stop=None,
        return_format="",
    ):
        print(f"  🧮 Qwen Inference...")
        print(f"    - Max tokens: {max_token_length}")
        print(f"    - Temperature: {temperature}")
        print(f"    - Top-p: {top_p}")

        messages = [
            {"role": "system", "content": system_prompt},
            {"role": "user", "content": prompt}
        ]

        text = self.tokenizer.apply_chat_template(
            messages,
            tokenize=False,
            add_generation_prompt=True,
            enable_thinking=False
        )

        model_inputs = self.tokenizer([text], return_tensors="pt").to(self.device)

        print(f"    - Input tokens: {model_inputs.input_ids.shape[1]}")

        with torch.no_grad():
            generated_ids = self.model.generate(
                **model_inputs,
                max_new_tokens=max_token_length,
                temperature=temperature,
                top_p=top_p,
                top_k=top_k,
                min_p=min_p,
                do_sample=True if temperature > 0 else False,
                repetition_penalty=1.0,
            )

        generated_ids = [
            output_ids[len(input_ids):]
            for input_ids, output_ids in zip(model_inputs.input_ids, generated_ids)
        ]

        response = self.tokenizer.batch_decode(
            generated_ids, skip_special_tokens=True
        )[0]

        response = response.split("<think>")[0]

        response = re.sub(r'<think>.*?</think>', '', response, flags=re.DOTALL).strip()

        print(f"    ✅ Generated {len(response)} chars\n")

        return response