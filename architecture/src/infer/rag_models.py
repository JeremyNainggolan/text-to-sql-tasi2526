# src/infer/rag_models.py

import chromadb
from sentence_transformers import SentenceTransformer

VECTOR_DB_PATH = "knowledge_base/tasi113_knowledge_base"
EMBED_MODEL    = "../../models/Qwen3-Embedding-0.6B"

SIMILARITY_THRESHOLD = 0.5
N_CANDIDATES         = 8

class RAGRetriever:
    def __init__(self):
        self.retriever  = SentenceTransformer(EMBED_MODEL, trust_remote_code=True)
        self.db_client  = chromadb.PersistentClient(path=VECTOR_DB_PATH)
        self.collection = self.db_client.get_collection(name="text2sql_knowledge_base")

    def retrieve(self, question: str) -> dict | None:
        query_vector = self.retriever.encode([question], normalize_embeddings=True).tolist()
        results = self.collection.query(
            query_embeddings=query_vector,
            n_results=N_CANDIDATES,
            include=["metadatas", "distances"],
        )
        if not results["metadatas"] or not results["metadatas"][0]:
            return None

        best_per_source: dict[str, tuple[float, dict]] = {}
        for meta, dist in zip(results["metadatas"][0], results["distances"][0]):
            similarity = 1 - dist
            source_id  = meta.get("source_id", "")
            if source_id not in best_per_source or similarity > best_per_source[source_id][0]:
                best_per_source[source_id] = (similarity, meta)

        best_source_id = max(best_per_source, key=lambda sid: best_per_source[sid][0])
        best_score, best_meta = best_per_source[best_source_id]

        if best_score < SIMILARITY_THRESHOLD:
            return None

        return {
            "question": best_meta.get("question"),
            "sql":      best_meta.get("sql"),
            "evidence": best_meta.get("evidence"),
        }