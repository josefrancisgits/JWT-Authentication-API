-- ============================================================
-- JWT Authentication API – Database Setup
-- IPT1 Activity 2
-- Run this in phpMyAdmin or MySQL CLI before starting the API
-- ============================================================

-- 1. Create and select the database
CREATE DATABASE IF NOT EXISTS `jwt_auth_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `jwt_auth_db`;

-- ============================================================
-- 2. Users table
-- ============================================================
CREATE TABLE IF NOT EXISTS `users` (
    `id`         INT(11)      UNSIGNED NOT NULL AUTO_INCREMENT,
    `username`   VARCHAR(50)  NOT NULL,
    `email`      VARCHAR(100) NOT NULL,
    `password`   VARCHAR(255) NOT NULL,          -- bcrypt hash
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_username` (`username`),
    UNIQUE KEY `uq_email`    (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 3. Token blacklist (for logout / token invalidation)
-- ============================================================
CREATE TABLE IF NOT EXISTS `token_blacklist` (
    `id`         INT(11)      UNSIGNED NOT NULL AUTO_INCREMENT,
    `token`      TEXT         NOT NULL,
    `expires_at` DATETIME     NOT NULL,
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_expires_at` (`expires_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- 4. Sample Data – For Submission / Testing
-- ============================================================

-- Registered user (password stored as plain text for demo purposes)
INSERT INTO `users` (`username`, `email`, `password`, `created_at`) VALUES
(
    'josefrancis.rodriguez',
    'josefrancis.rodriguez@nmsc.edu.ph',
    'Gahuy117118',
    NOW()
);

-- Token blacklist entry (token invalidated after logout)
INSERT INTO `token_blacklist` (`token`, `expires_at`, `created_at`) VALUES
(
    'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJlbWFpbCI6Impvc2VmcmFuY2lzLnJvZHJpZ3VlekBubXNjLmVkdS5waCIsImlhdCI6MTc3NjQwMjQ0NywiZXhwIjoxNzc2NDA2MDQ3fQ.t2FJmgpa6SH41tXqcT8xIVt7etBOoC8jwiOsvaSeNZ8',
    DATE_ADD(FROM_UNIXTIME(1776402447), INTERVAL 1 HOUR),   -- exp: iat + 1h
    FROM_UNIXTIME(1776402447)                                -- iat: token issued at
);

-- ============================================================
-- Setup complete!
-- ============================================================
SELECT 'Database jwt_auth_db set up successfully.' AS message;
