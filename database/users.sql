-- Lesson 11 (Simple Auth) – Database update
-- Create users table for pp_vote (matches User model: password_hash)

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` VARCHAR(20) NOT NULL DEFAULT 'user',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- If you already created `users` with a `password` column instead:
-- Run this quick fix (choose ONE option):

-- Option A (recommended): add password_hash column (keep old password column if present)
-- ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NOT NULL AFTER email;

-- Option B (if the table is empty / safe to rename): rename password -> password_hash
-- ALTER TABLE users CHANGE COLUMN password password_hash VARCHAR(255) NOT NULL;

-- NOTE:
-- Do NOT insert a plain-text password here.
-- Use the in-app seeder route (?page=seed-admin&key=SEED) after creating/fixing the table,
-- because it will generate a secure password hash using password_hash().
