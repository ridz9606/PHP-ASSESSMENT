-- SQL to create the database and table for CORE PHP ASSESSMENT
-- Create database (run as a user with privileges):
CREATE DATABASE IF NOT EXISTS core_php_assessment CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE core_php_assessment;
CREATE TABLE IF NOT EXISTS feedback (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  contact VARCHAR(255) NOT NULL,
  order_number VARCHAR(100),
  rating TINYINT NOT NULL DEFAULT 5,
  comments TEXT,
  created_at DATETIME NOT NULL,
  INDEX (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
