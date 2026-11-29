-- MySQL/XAMPP schema only. Neon/Render deployments must use schema.postgres.sql.
-- Ryzop Care rebuilt schema. Import into a NEW database for a fresh installation.
CREATE DATABASE IF NOT EXISTS ryzop_care CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ryzop_care;

CREATE TABLE IF NOT EXISTS users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) NOT NULL UNIQUE,
 email VARCHAR(120) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL,
 role ENUM('user','counsellor','admin') NOT NULL DEFAULT 'user',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, last_login_at TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS remember_tokens (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NOT NULL,
 selector CHAR(24) NOT NULL UNIQUE, validator_hash CHAR(64) NOT NULL, expires_at DATETIME NOT NULL,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS login_attempts (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, ip_address VARCHAR(45) NOT NULL,
 identifier VARCHAR(120) NOT NULL, attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX(ip_address,identifier,attempted_at)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS conversations (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NOT NULL,
 title VARCHAR(150) NOT NULL DEFAULT 'New conversation',
 risk_level ENUM('low','medium','high','crisis') NOT NULL DEFAULT 'low',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS messages (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, conversation_id INT UNSIGNED NOT NULL,
 role ENUM('user','assistant') NOT NULL, content TEXT NOT NULL,
 risk_level ENUM('low','medium','high','crisis') NULL, intent VARCHAR(40) NULL,
 source_ids JSON NULL, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX(conversation_id,id), FOREIGN KEY(conversation_id) REFERENCES conversations(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS knowledge_articles (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, slug VARCHAR(80) NOT NULL UNIQUE,
 category VARCHAR(50) NOT NULL, title VARCHAR(150) NOT NULL, summary VARCHAR(255) NOT NULL, body TEXT NOT NULL, keywords VARCHAR(500) NULL,
 source_name VARCHAR(180) NOT NULL DEFAULT 'Unverified legacy content', source_organisation VARCHAR(180) NULL, source_url VARCHAR(500) NULL,
 source_reference VARCHAR(255) NULL, publication_date DATE NULL, retrieved_at DATE NULL, approval_status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
 is_active TINYINT(1) NOT NULL DEFAULT 0, is_outdated TINYINT(1) NOT NULL DEFAULT 0, submitted_by INT UNSIGNED NULL, reviewed_by INT UNSIGNED NULL,
 reviewed_at DATETIME NULL, review_due_at DATE NULL, review_notes TEXT NULL, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY(submitted_by) REFERENCES users(id) ON DELETE SET NULL,
 FOREIGN KEY(reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
 INDEX(approval_status,is_active,category)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS referrals (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, conversation_id INT UNSIGNED NOT NULL,
 user_message_id INT UNSIGNED NOT NULL, risk_level ENUM('high','crisis') NOT NULL,
 reason VARCHAR(180) NOT NULL, status ENUM('pending','reviewed','closed') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, reviewed_by INT UNSIGNED NULL, reviewed_at DATETIME NULL,
 FOREIGN KEY(conversation_id) REFERENCES conversations(id) ON DELETE CASCADE,
 FOREIGN KEY(user_message_id) REFERENCES messages(id) ON DELETE CASCADE,
 FOREIGN KEY(reviewed_by) REFERENCES users(id) ON DELETE SET NULL,
 INDEX(status,created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS knowledge_sources (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, source_key VARCHAR(80) NOT NULL UNIQUE,
 organisation VARCHAR(180) NOT NULL, title VARCHAR(300) NOT NULL, url VARCHAR(500) NULL,
 publication_date VARCHAR(40) NULL, retrieved_at DATE NULL,
 status ENUM('summarised','requires_review','unavailable') NOT NULL DEFAULT 'requires_review',
 notes TEXT NULL, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- After this file, import knowledge_seed_2026_11.sql for the reviewed-source Knowledge Hub drafts (all pending).
-- Existing starter articles are deliberately pending until a qualified reviewer verifies provenance and content.
INSERT IGNORE INTO knowledge_articles(slug,category,title,summary,body,source_name,approval_status,is_active) VALUES
('what-is-hiv','Basics','Understanding HIV and AIDS','What HIV is, and how it differs from AIDS.','HIV (human immunodeficiency virus) attacks the immune system, the body''s defence against infection. Without treatment it can weaken the immune system over time.\n\nAIDS is the most advanced stage of untreated HIV infection. With modern treatment, most people with HIV never develop AIDS and live long, healthy lives.\n\nHIV is passed on through certain body fluids (blood, semen, vaginal fluids, breast milk), most commonly through unprotected sex, sharing needles, and from mother to child during pregnancy, birth or breastfeeding. It is not passed on by hugging, sharing food, or everyday contact.','Legacy starter text - source verification required','pending',0),
('hiv-testing','Testing','HIV testing: what to expect','Types of tests, the window period and confidentiality.','An HIV test is the only way to know your status. A health worker can explain the test and when to repeat it based on the type of test and your situation. A positive result is normally confirmed following national guidelines.','Legacy starter text - source verification required','pending',0),
('art-treatment','Treatment','Antiretroviral therapy (ART)','How treatment works and why taking it every day matters.','Antiretroviral therapy (ART) is a combination of medicines used to treat HIV. If you have questions about side effects, missed doses or treatment, speak to your clinic. Do not stop or change treatment without talking to a health worker.','Legacy starter text - source verification required','pending',0),
('undetectable','Treatment','Undetectable = Untransmittable (U=U)','Why sustained viral suppression stops sexual transmission.','The U=U message concerns people living with HIV who maintain an undetectable viral load while taking treatment. Discuss individual circumstances and monitoring with a qualified health worker.','Legacy starter text - source verification required','pending',0),
('pep-prep','Prevention','PEP and PrEP: preventing HIV','Emergency medicine after exposure, and prevention medicine.','PEP and PrEP are HIV prevention options. Possible exposure needs urgent assessment at a health facility, especially because PEP is time-sensitive. Ryzop Care does not assess exposure or prescribe medication.','Legacy starter text - source verification required','pending',0),
('coping-stigma','Wellbeing','Coping with a diagnosis and stigma','Looking after your emotional health.','It is normal to experience difficult emotions after an HIV diagnosis. A counsellor, trusted person or peer support group may provide support. If you feel unsafe or may harm yourself, seek immediate help.','Legacy starter text - source verification required','pending',0),
('disclosure','Wellbeing','Telling others about your status','Thinking through if, when and how to disclose.','Decisions about disclosure can be personal and may benefit from confidential counselling. Consider safety and seek advice from a qualified counsellor about your circumstances.','Legacy starter text - source verification required','pending',0),
('pregnancy-pmtct','Family','HIV, pregnancy and babies','Preventing mother-to-child transmission.','For HIV, pregnancy, infant feeding and prevention of mother-to-child transmission, speak with an antenatal health worker who can provide guidance based on current national guidelines.','Legacy starter text - source verification required','pending',0);
