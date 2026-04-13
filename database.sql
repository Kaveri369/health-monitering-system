-- Create database
CREATE DATABASE IF NOT EXISTS `health_monitoring`;
USE `health_monitoring`;

-- Users table
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'user') DEFAULT 'user',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default Admin User (Password is 'admin123')
-- password_hash('admin123', PASSWORD_DEFAULT) produces something like $2y$10$T.vV...
INSERT INTO `users` (`username`, `password`, `role`) VALUES 
('admin', '$2y$10$U6Y/c5rG8sZJ8w0A2mKee.p9Uv49t9sIf3n1i5fW7J08bRyT5Nq1S', 'admin');

-- Health Reports table
CREATE TABLE IF NOT EXISTS `health_reports` (
    `id` INT(11) AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT(11) NOT NULL,
    `heart_rate` FLOAT NOT NULL,
    `spo2` FLOAT NOT NULL,
    `temperature` FLOAT NOT NULL,
    `health_status` ENUM('Good', 'Moderate', 'Bad') NOT NULL,
    `precautions` TEXT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);
