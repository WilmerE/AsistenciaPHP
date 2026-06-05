-- Migration: create card mapping and attendance log tables
-- Run: mysql -u root -p colegio_db < migrations/20251019_create_cards_and_attendance.sql

START TRANSACTION;

CREATE TABLE IF NOT EXISTS `card` (
  `uid` varchar(64) NOT NULL,
  `user_ptr_id` int DEFAULT NULL,
  `issued_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `revoked` tinyint(1) NOT NULL DEFAULT 0,
  `note` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`uid`),
  KEY (`user_ptr_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `attendance_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_ptr_id` int DEFAULT NULL,
  `uid` varchar(64) NOT NULL,
  `reader_id` varchar(100) DEFAULT NULL,
  `ts` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `raw_payload` text,
  PRIMARY KEY (`id`),
  KEY (`user_ptr_id`),
  KEY (`uid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
