FROM mysql:8.4

COPY database/schema.sql /docker-entrypoint-initdb.d/001_schema.sql
COPY database/knowledge_seed_2026_11.sql /docker-entrypoint-initdb.d/002_knowledge_seed.sql
