-- Ryzop Care migration 2026-11: conversational AI and Knowledge Hub improvements.
-- Safe to run more than once on MariaDB 10.3+ (XAMPP). It only ADDS columns/tables.
-- It does not drop, recreate or overwrite users, conversations, messages or existing articles.
-- Prerequisite: database/migrate_existing.sql has already been applied (or the DB was created from schema.sql).
-- BACK UP THE DATABASE FIRST.
USE ryzop_care;

ALTER TABLE knowledge_articles
  ADD COLUMN IF NOT EXISTS keywords VARCHAR(500) NULL AFTER body,
  ADD COLUMN IF NOT EXISTS source_organisation VARCHAR(180) NULL AFTER source_name,
  ADD COLUMN IF NOT EXISTS retrieved_at DATE NULL AFTER publication_date,
  ADD COLUMN IF NOT EXISTS is_outdated TINYINT(1) NOT NULL DEFAULT 0 AFTER is_active,
  ADD COLUMN IF NOT EXISTS review_due_at DATE NULL AFTER reviewed_at;

ALTER TABLE messages
  ADD COLUMN IF NOT EXISTS intent VARCHAR(40) NULL AFTER risk_level;

-- Register of research sources, including ones that could not be read or verified.
CREATE TABLE IF NOT EXISTS knowledge_sources (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  source_key VARCHAR(80) NOT NULL UNIQUE,
  organisation VARCHAR(180) NOT NULL,
  title VARCHAR(300) NOT NULL,
  url VARCHAR(500) NULL,
  publication_date VARCHAR(40) NULL,
  retrieved_at DATE NULL,
  status ENUM('summarised','requires_review','unavailable') NOT NULL DEFAULT 'requires_review',
  notes TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Next step: import database/knowledge_seed_2026_11.sql to add the new PENDING articles.
