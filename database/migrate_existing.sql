-- Run ONCE against an existing Ryzop Care database created with the previous schema.
-- Back up the database first. This migration preserves existing user/conversation data.
USE ryzop_care;
ALTER TABLE users ADD COLUMN role ENUM('user','counsellor','admin') NOT NULL DEFAULT 'user' AFTER password_hash;
ALTER TABLE messages ADD COLUMN source_ids JSON NULL AFTER risk_level;
ALTER TABLE knowledge_articles
 ADD COLUMN source_name VARCHAR(180) NOT NULL DEFAULT 'Unverified legacy content' AFTER body,
 ADD COLUMN source_url VARCHAR(500) NULL AFTER source_name,
 ADD COLUMN source_reference VARCHAR(255) NULL AFTER source_url,
 ADD COLUMN publication_date DATE NULL AFTER source_reference,
 ADD COLUMN approval_status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending' AFTER publication_date,
 ADD COLUMN is_active TINYINT(1) NOT NULL DEFAULT 0 AFTER approval_status,
 ADD COLUMN submitted_by INT UNSIGNED NULL AFTER is_active,
 ADD COLUMN reviewed_by INT UNSIGNED NULL AFTER submitted_by,
 ADD COLUMN reviewed_at DATETIME NULL AFTER reviewed_by,
 ADD COLUMN review_notes TEXT NULL AFTER reviewed_at,
 ADD COLUMN created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 ADD COLUMN updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP;
CREATE TABLE referrals (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, conversation_id INT UNSIGNED NOT NULL,
 user_message_id INT UNSIGNED NOT NULL, risk_level ENUM('high','crisis') NOT NULL,
 reason VARCHAR(180) NOT NULL, status ENUM('pending','reviewed','closed') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, reviewed_by INT UNSIGNED NULL, reviewed_at DATETIME NULL,
 FOREIGN KEY(conversation_id) REFERENCES conversations(id) ON DELETE CASCADE,
 FOREIGN KEY(user_message_id) REFERENCES messages(id) ON DELETE CASCADE,
 FOREIGN KEY(reviewed_by) REFERENCES users(id) ON DELETE SET NULL, INDEX(status,created_at)
) ENGINE=InnoDB;
-- Existing articles remain pending by design. A counsellor must verify every source before approval.
