# src/infer/rag_models.py
import chromadb
from sentence_transformers import SentenceTransformer

VECTOR_DB_PATH = "knowledge_base/tasi113_knowledge_base" 
EMBED_MODEL    = "../../models/Qwen3-Embedding-0.6B"
SIMILARITY_THRESHOLD = 0.6 
N_CANDIDATES         = 3

class RAGRetriever:
    def __init__(self):
        self.retriever  = SentenceTransformer(EMBED_MODEL, trust_remote_code=True)
        self.db_client  = chromadb.PersistentClient(path=VECTOR_DB_PATH)
        self.collection = self.db_client.get_collection(name="text2sql_knowledge_base")

    def retrieve(self, question: str, evidence: str = "") -> dict | None:
        queries = [question]
        if evidence:
            queries.append(evidence)
        
        query_vectors = self.retriever.encode(queries, normalize_embeddings=True).tolist()
        
        res_q = self.collection.query(query_embeddings=[query_vectors[0]], n_results=N_CANDIDATES, include=["metadatas", "distances"])
        
        res_e = None
        if evidence:
            res_e = self.collection.query(query_embeddings=[query_vectors[1]], n_results=N_CANDIDATES, include=["metadatas", "distances"])

        scored_results = {}

        # Proses hasil dari Question (Weight: 1.0)
        if res_q["metadatas"] and res_q["metadatas"][0]:
            for meta, dist in zip(res_q["metadatas"][0], res_q["distances"][0]):
                similarity = 1 - dist
                sid = meta.get("source_id", "unknown")
                scored_results[sid] = [similarity, meta]

        # Proses hasil dari Evidence (Weight: 1.5 - Prioritas Lebih Tinggi)
        if res_e and res_e["metadatas"] and res_e["metadatas"][0]:
            for meta, dist in zip(res_e["metadatas"][0], res_e["distances"][0]):
                similarity = (1 - dist) * 1.5  # Memberikan bobot 50% lebih tinggi
                sid = meta.get("source_id", "unknown")
                
                if sid in scored_results:
                    # Jika muncul di keduanya, tambahkan skornya (Bonus Overlap)
                    scored_results[sid][0] += similarity
                else:
                    scored_results[sid] = [similarity, meta]

        if not scored_results:
            return None

        best_sid = max(scored_results, key=lambda k: scored_results[k][0])
        best_score, best_meta = scored_results[best_sid]

        if best_score < SIMILARITY_THRESHOLD:
            return None

        return {
            "question": best_meta.get("question"),
            "sql":      best_meta.get("sql"),
            "evidence": best_meta.get("evidence"),
        }