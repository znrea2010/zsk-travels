CREATE DATABASE IF NOT EXISTS zsk_travels CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE zsk_travels;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS enquiries (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reference_code VARCHAR(20) NOT NULL UNIQUE,
  enquiry_type ENUM('visa','travel') NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  nationality VARCHAR(100) NULL,
  purpose VARCHAR(80) NULL,
  destination VARCHAR(120) NULL,
  travel_date DATE NULL,
  message TEXT NULL,
  status VARCHAR(60) NOT NULL DEFAULT 'Received',
  created_at DATETIME NOT NULL,
  INDEX idx_reference_email (reference_code,email),
  INDEX idx_created_at (created_at)
) ENGINE=InnoDB;
