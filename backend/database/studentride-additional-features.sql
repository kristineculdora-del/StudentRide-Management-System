USE studentride;

CREATE TABLE IF NOT EXISTS student_accounts (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(180) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 student_id BIGINT UNSIGNED NULL,
 grade_level VARCHAR(30) NULL,
 section VARCHAR(80) NULL,
 school_year VARCHAR(20) NULL,
 parent_name VARCHAR(150) NULL,
 parent_phone VARCHAR(40) NULL,
 pickup_address TEXT NULL,
 profile_image VARCHAR(255) NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 CONSTRAINT fk_account_student FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE SET NULL
) ENGINE=InnoDB;

ALTER TABLE students ADD COLUMN IF NOT EXISTS graduating TINYINT(1) NOT NULL DEFAULT 0;
ALTER TABLE students ADD COLUMN IF NOT EXISTS profile_image VARCHAR(255) NULL;
ALTER TABLE admins ADD COLUMN IF NOT EXISTS profile_image VARCHAR(255) NULL;
ALTER TABLE student_accounts ADD COLUMN IF NOT EXISTS profile_image VARCHAR(255) NULL;
ALTER TABLE attendance ADD COLUMN IF NOT EXISTS rode TINYINT(1) NOT NULL DEFAULT 0;

CREATE TABLE IF NOT EXISTS trip_locations (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 admin_id BIGINT UNSIGNED NOT NULL,
 trip_status ENUM('active','ended') NOT NULL DEFAULT 'active',
 latitude DECIMAL(10,7) NOT NULL,
 longitude DECIMAL(10,7) NOT NULL,
 accuracy DECIMAL(10,2) NULL,
 recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 ended_at DATETIME NULL,
 INDEX idx_trip_active (trip_status, recorded_at),
 FOREIGN KEY(admin_id) REFERENCES admins(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS messages (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 student_id BIGINT UNSIGNED NOT NULL,
 sender_role ENUM('admin','student') NOT NULL,
 sender_id BIGINT UNSIGNED NOT NULL,
 message TEXT NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 read_at DATETIME NULL,
 INDEX idx_messages_student (student_id, created_at),
 FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO system_settings(setting_key,setting_value)
VALUES ('registration_control', JSON_OBJECT('is_open',true,'max_passengers',20))
ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);

ALTER TABLE registrations ADD COLUMN IF NOT EXISTS school_year VARCHAR(20) NULL;

ALTER TABLE student_accounts ADD COLUMN IF NOT EXISTS grade_level VARCHAR(30) NULL;
ALTER TABLE student_accounts ADD COLUMN IF NOT EXISTS section VARCHAR(80) NULL;
ALTER TABLE student_accounts ADD COLUMN IF NOT EXISTS school_year VARCHAR(20) NULL;
ALTER TABLE student_accounts ADD COLUMN IF NOT EXISTS parent_name VARCHAR(150) NULL;
ALTER TABLE student_accounts ADD COLUMN IF NOT EXISTS parent_phone VARCHAR(40) NULL;
ALTER TABLE student_accounts ADD COLUMN IF NOT EXISTS pickup_address TEXT NULL;
