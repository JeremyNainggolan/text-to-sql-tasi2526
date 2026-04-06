# src/infer/rag_models.py
import os
import logging
import chromadb
from sentence_transformers import SentenceTransformer

logger = logging.getLogger(__name__)

# ============================================================
# PATH CONFIG (FIXED)
# ============================================================
BASE_CHATBOT_DIR = os.path.dirname(os.path.dirname(os.path.dirname(__file__)))
ROOT_DIR = os.path.dirname(os.path.dirname(BASE_CHATBOT_DIR))

VECTOR_DB_PATH = os.path.join(BASE_CHATBOT_DIR, "knowledge_base/tasi113_knowledge_base")
EMBED_MODEL = os.path.join(ROOT_DIR, "models/Qwen3-Embedding-0.6B")

SIMILARITY_THRESHOLD = 0.4
N_CANDIDATES = 5


# ============================================================
# SINGLETON (IMPORTANT untuk API)
# ============================================================
_embedding_model = None


def get_embedding_model():
    global _embedding_model
    if _embedding_model is None:
        logger.info("Loading embedding model...")
        _embedding_model = SentenceTransformer(
            EMBED_MODEL,
            trust_remote_code=True
        )
    return _embedding_model


# ============================================================
# RAG RETRIEVER
# ============================================================
class RAGRetriever:
    def __init__(self):
        try:
            self.retriever = get_embedding_model()
            self.db_client = chromadb.PersistentClient(path=VECTOR_DB_PATH)
            self.collection = self.db_client.get_collection(
                name="text2sql_knowledge_base"
            )
        except Exception as e:
            raise RuntimeError(f"Gagal init RAG: {e}")

    def retrieve(self, question: str, evidence: str = "") -> dict | None:
        try:
            queries = [question]
            if evidence:
                queries.append(evidence)

            query_vectors = self.retriever.encode(
                queries,
                normalize_embeddings=True
            ).tolist()

            # ===== QUERY QUESTION =====
            res_q = self.collection.query(
                query_embeddings=[query_vectors[0]],
                n_results=N_CANDIDATES,
                include=["metadatas", "distances"]
            )

            # ===== QUERY EVIDENCE =====
            res_e = None
            if evidence:
                res_e = self.collection.query(
                    query_embeddings=[query_vectors[1]],
                    n_results=N_CANDIDATES,
                    include=["metadatas", "distances"]
                )

            scored_results = {}

            # --- Question weight (1.0)
            if res_q.get("metadatas") and res_q["metadatas"][0]:
                for meta, dist in zip(res_q["metadatas"][0], res_q["distances"][0]):
                    similarity = 1 - dist
                    sid = meta.get("source_id", "unknown")
                    scored_results[sid] = [similarity, meta]

            # --- Evidence weight (1.5)
            if res_e and res_e.get("metadatas") and res_e["metadatas"][0]:
                for meta, dist in zip(res_e["metadatas"][0], res_e["distances"][0]):
                    similarity = (1 - dist) * 1.5
                    sid = meta.get("source_id", "unknown")

                    if sid in scored_results:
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
                "sql": best_meta.get("sql"),
                "evidence": best_meta.get("evidence"),
            }

        except Exception as e:
            logger.error(f"RAG error: {e}")
            return None