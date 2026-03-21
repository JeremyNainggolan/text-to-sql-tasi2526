# src/prompts/for_infer.py

# ======================================================================
# System Prompt
# ======================================================================
system_prompt = """You are an expert SQLite SQL query generator.
Given a database schema, an optional evidence hint, and a natural language question,
generate a syntactically correct and semantically accurate SQLite SQL query.
Always wrap your final SQL inside ```sqlite ... ``` code blocks."""


# ======================================================================
# Initial SQL Generation Prompt  (Qwen — Step 1)
#
# Variabel  : {schema}, {evidence}, {question}, {rag_block}
# Catatan   : {rag_block} diisi oleh rag_example_block jika RAG
#             menemukan contoh serupa, atau "" jika tidak ada hasil.
# ======================================================================
initial_sql_prompt = """You are given a SQLite database schema, an optional evidence hint, \
and a natural language question. Your task is to generate a correct SQLite SQL query \
that answers the question.

### Instructions:
- Use only the tables and columns present in the schema below.
- If a column or table name contains spaces, wrap it in backticks (e.g. `column name`).
- Use JOIN when data from multiple tables is needed.
- Use WHERE, GROUP BY, ORDER BY, HAVING, and LIMIT as appropriate.
- Do NOT use columns or tables that are not in the schema.
- If the evidence provides hints about values or mappings, use them.
- Always wrap your final SQL query inside ```sqlite ... ```.

### Database Schema:
{schema}

{rag_block}### Evidence:
{evidence}

### Question:
{question}

### SQL Query:
"""

# Block few-shot RAG yang di-inject ke dalam initial_sql_prompt
# ketika RAGRetriever menemukan contoh dengan similarity >= threshold.
rag_example_block = """### Similar Example (for reference only):
Question : {rag_question}
Evidence : {rag_evidence}
SQL      : {rag_sql}

"""


# ======================================================================
# SQL → Schema Reasoning  (BAM Step 1)
#
# Variabel : {schema}, {sql}
# ======================================================================
sql2sr_user_prompt = """Given the following schema and SQL query, generate a Schema Reasoning (SR) \
that explains which tables and columns are used and why they are needed to answer the query.

### Schema:
{schema}

### SQL:
{sql}

Wrap your answer inside ```SR ... ```.
"""


# ======================================================================
# Mask Schema Reasoning  (BAM Step 2)
#
# Variabel : {sr}
# ======================================================================
mask_schema_user_prompt = """Given the following Schema Reasoning (SR), mask all specific \
table and column names with [MASK] while preserving the full reasoning structure and logic.

### Schema Reasoning:
{sr}

Wrap your masked SR inside ```SR ... ```.
"""


# ======================================================================
# Fill-in Schema Augmentation  (SAM)
#
# Variabel : {schema}, {highlighted_schema}, {question}, {evidence}, {masked_sr}
# ======================================================================
fill_in_schema_user_prompt = """You are given a full database schema, a highlighted subset of \
schema columns that were used in a generated SQL query, a question, an evidence hint, \
and a masked Schema Reasoning (SR) where table/column names are replaced with [MASK].

Your task is to fill in all [MASK] tokens with the most appropriate table.column \
references from the full schema, guided by the question and evidence.

### Full Schema:
{schema}

### Highlighted Schema (columns referenced in generated SQL):
{highlighted_schema}

### Question:
{question}

### Evidence:
{evidence}

### Masked Schema Reasoning:
{masked_sr}

Fill in all [MASK] tokens with correct table.column references. \
Wrap your completed SR inside ```SR ... ```.
"""


# ======================================================================
# Schema Reasoning Refinement  (LOM)
#
# Variabel : {schema}, {column_description}, {question}, {evidence}, {sr}
# ======================================================================
sr2sr_user_prompt = """You are given a database schema with column descriptions, a question, \
an evidence hint, and a Schema Reasoning (SR). Your task is to refine the SR so it is \
more accurate, complete, and fully aligned with the question intent.

### Schema:
{schema}

### Column Descriptions:
{column_description}

### Question:
{question}

### Evidence:
{evidence}

### Current Schema Reasoning:
{sr}

Produce an improved and refined SR. Wrap your answer inside ```SR ... ```.
"""


# ======================================================================
# Final SR → SQL Generation  (Qwen — Step 5)
#
# Variabel : {schema}, {fk_dic}, {column_description}, {question}, {evidence}, {sr}
# ======================================================================
ft_sr_to_sql = """You are an expert SQLite SQL generator. Given a refined Schema Reasoning (SR), \
database schema, foreign key relationships, column descriptions, and a question, \
generate the final correct SQLite SQL query.

### Schema:
{schema}

### Foreign Keys:
{fk_dic}

### Column Descriptions:
{column_description}

### Question:
{question}

### Evidence:
{evidence}

### Schema Reasoning:
{sr}

Generate the final SQL query. Wrap it inside ```sqlite ... ```.
"""