CREATE DATABASE IF NOT EXISTS `smart_visitor_photo_wall` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'student'@'localhost' IDENTIFIED BY 'student';
GRANT ALL PRIVILEGES ON `smart_visitor_photo_wall`.* TO 'student'@'localhost';
FLUSH PRIVILEGES;
USE `smart_visitor_photo_wall`;

CREATE TABLE IF NOT EXISTS `admins` (
  `admin_id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(190) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`admin_id`), UNIQUE KEY `uq_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `visitors` (
  `visitor_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(190) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `last_seen_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`visitor_id`), UNIQUE KEY `uq_visitors_email` (`email`), KEY `idx_visitors_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `photos` (
  `photo_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `visitor_id` BIGINT UNSIGNED NOT NULL,
  `original_filename` VARCHAR(255) NOT NULL,
  `stored_filename` VARCHAR(255) NOT NULL,
  `file_path` VARCHAR(500) NOT NULL,
  `mime_type` VARCHAR(100) NOT NULL,
  `file_size` INT UNSIGNED NOT NULL,
  `status` ENUM('pending','approved','rejected','deleted') NOT NULL DEFAULT 'pending',
  `uploaded_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `reviewed_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`photo_id`), KEY `idx_photos_visitor_id` (`visitor_id`), KEY `idx_photos_status_uploaded` (`status`,`uploaded_at`),
  CONSTRAINT `fk_photos_visitor` FOREIGN KEY (`visitor_id`) REFERENCES `visitors` (`visitor_id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `slideshow_settings` (
  `setting_id` TINYINT UNSIGNED NOT NULL,
  `photo_duration_seconds` TINYINT UNSIGNED NOT NULL DEFAULT 5,
  `slideshow_enabled` TINYINT(1) NOT NULL DEFAULT 1,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`setting_id`),
  CONSTRAINT `chk_photo_duration` CHECK (`photo_duration_seconds` BETWEEN 1 AND 60)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `slideshow_settings` (`setting_id`,`photo_duration_seconds`,`slideshow_enabled`) VALUES (1,5,1)
ON DUPLICATE KEY UPDATE `setting_id`=VALUES(`setting_id`);

CREATE TABLE IF NOT EXISTS `removal_requests` (
  `request_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `photo_id` BIGINT UNSIGNED NOT NULL,
  `visitor_id` BIGINT UNSIGNED NOT NULL,
  `reason` VARCHAR(1000) NULL,
  `status` ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `requested_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `resolved_at` DATETIME NULL DEFAULT NULL,
  PRIMARY KEY (`request_id`), KEY `idx_removal_status_requested` (`status`,`requested_at`), KEY `idx_removal_photo_id` (`photo_id`), KEY `idx_removal_visitor_id` (`visitor_id`),
  CONSTRAINT `fk_removal_photo` FOREIGN KEY (`photo_id`) REFERENCES `photos` (`photo_id`) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_removal_visitor` FOREIGN KEY (`visitor_id`) REFERENCES `visitors` (`visitor_id`) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
