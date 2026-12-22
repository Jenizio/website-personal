-- =====================================================================
-- Portfolio Website Database Schema
-- Database: portfolio_db
-- Compatibility: MySQL 5.7+ / MySQL 8.0+ / MariaDB 10.3+
-- Designed for: Personal Developer Portfolio
-- =====================================================================

-- Step 1: Create Database if it does not already exist
CREATE DATABASE IF NOT EXISTS `portfolio_db` 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE `portfolio_db`;

-- Step 2: Drop existing table if recreating (optional safety check)
-- DROP TABLE IF EXISTS `contact_messages`;

-- Step 3: Create contact_messages table
CREATE TABLE IF NOT EXISTS `contact_messages` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(191) NOT NULL,
    `subject` VARCHAR(255) NOT NULL,
    `message` TEXT NOT NULL,
    `ip_address` VARCHAR(45) NULL DEFAULT NULL,
    `user_agent` VARCHAR(255) NULL DEFAULT NULL,
    `is_read` TINYINT(1) UNSIGNED NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_email` (`email`),
    INDEX `idx_created_at` (`created_at`),
    INDEX `idx_is_read` (`is_read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Step 4: Insert sample entry for testing verification
INSERT INTO `contact_messages` (`full_name`, `email`, `subject`, `message`, `is_read`, `created_at`) 
VALUES (
    'Portfolio Demo Visitor',
    'visitor@example.com',
    'Inquiry regarding Web & ML Projects',
    'Hello! I reviewed your portfolio and was impressed by your Student Performance classification and Sentiment Analysis work. Looking forward to connecting!',
    1,
    NOW()
) ON DUPLICATE KEY UPDATE `id` = `id`;
