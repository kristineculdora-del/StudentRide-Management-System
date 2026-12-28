USE studentride;
CREATE TABLE IF NOT EXISTS student_accounts (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(180) NOT NULL, email VARCHAR(190) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL, student_id BIGINT UNSIGNED NULL, is_active TINYINT(1) NOT NULL DEFAULT 1, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_account_student FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE SET NULL
) ENGINE=InnoDB;
ALTER TABLE registrations ADD COLUMN IF NOT EXISTS account_email VARCHAR(190) NULL;

-- Per-student notification dismissals (does not delete the admin announcement)
CREATE TABLE IF NOT EXISTS student_notification_dismissals (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 student_account_id BIGINT UNSIGNED NOT NULL,
 announcement_id BIGINT UNSIGNED NOT NULL,
 dismissed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_student_notice (student_account_id, announcement_id),
 CONSTRAINT fk_notice_student FOREIGN KEY(student_account_id) REFERENCES student_accounts(id) ON DELETE CASCADE,
 CONSTRAINT fk_notice_announcement FOREIGN KEY(announcement_id) REFERENCES announcements(id) ON DELETE CASCADE
) ENGINE=InnoDB;
