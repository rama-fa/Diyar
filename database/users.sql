/*
 Purpose: Creates the shared database (diyar_db) and the `users` table 
 that stores registered accounts. Used by register.php (INSERT),
 login.php and profile.php (SELECT)
*/

CREATE DATABASE IF NOT EXISTS diyar_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE diyar_db;

CREATE TABLE IF NOT EXISTS users (
  user_id       INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(255) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id),
  UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;