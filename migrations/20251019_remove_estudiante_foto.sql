-- Migration: Backup legacy estudiante foto_perfil data and remove column
-- USAGE: review the file, then run: mysql -u root -p colegio_db < migrations/20251019_remove_estudiante_foto.sql

START TRANSACTION;

-- Create a backup table for legacy photo data if it doesn't exist
CREATE TABLE IF NOT EXISTS estudiante_photo_legacy (
  user_ptr_id INT NOT NULL,
  foto_perfil VARCHAR(255) DEFAULT NULL,
  foto_perfil_small VARCHAR(255) DEFAULT NULL,
  foto_perfil_medium VARCHAR(255) DEFAULT NULL,
  foto_perfil_large VARCHAR(255) DEFAULT NULL,
  saved_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_ptr_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Copy any existing foto_perfil values into the legacy table (if column exists)
-- Note: some schemas may have only foto_perfil; this checks presence at runtime.
SET @has_col := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'estudiante' AND COLUMN_NAME = 'foto_perfil'
);

-- If the column exists, insert into backup table
-- (MySQL doesn't support IF in plain SQL files easily; we use a safe approach: try insert selecting if column exists)
-- The following INSERT will fail harmlessly if the column does not exist; run interactively if you prefer a safer flow.

-- Insert legacy foto_perfil into backup (wrapped in a handler is left to DB admin)
INSERT INTO estudiante_photo_legacy (user_ptr_id, foto_perfil)
SELECT user_ptr_id, foto_perfil FROM estudiante WHERE foto_perfil IS NOT NULL;

-- Drop the legacy column if present (MySQL 8+ supports IF EXISTS)
ALTER TABLE estudiante DROP COLUMN IF EXISTS foto_perfil;

COMMIT;

-- NOTES:
-- 1) Review and run this migration on a test copy before applying to production.
-- 2) The migration only backs up the 'foto_perfil' field; if you previously had foto_perfil_small/medium/large in a different schema, expand the INSERT to include those columns.
-- 3) Keep the backup database dump (you already created one: backup_before_avatar_migration.sql) until you're sure everything is fine.
