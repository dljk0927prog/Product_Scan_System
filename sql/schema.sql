-- Product Scan System database schema
CREATE DATABASE IF NOT EXISTS product_scan_system
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE product_scan_system;

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  display_name VARCHAR(100) NOT NULL DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  barcode VARCHAR(64) NOT NULL,
  name VARCHAR(200) NOT NULL,
  description TEXT NULL,
  category VARCHAR(100) NOT NULL DEFAULT '',
  price DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
  stock INT NOT NULL DEFAULT 0,
  image_url VARCHAR(500) NULL,
  status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uk_barcode (barcode),
  KEY idx_name (name),
  KEY idx_status (status)
) ENGINE=InnoDB;

-- Default admin: username=admin, password=admin123
INSERT INTO users (username, password_hash, display_name)
VALUES (
  'admin',
  '$2y$10$dho2Uenn9V2fqfHXLvJf2.dIt4PDL5Bk3lKAtRFPUC6nKYB1Rzgpq',
  'Administrator'
)
ON DUPLICATE KEY UPDATE username = username;

-- Sample products (common demo barcodes)
INSERT INTO products (barcode, name, description, category, price, stock, status) VALUES
('8901030865563', 'Sample Instant Noodles', 'Demo product for barcode scan testing', 'Food', 3.50, 120, 'active'),
('4902102072618', 'Sample Green Tea', 'Bottled green tea - demo item', 'Beverage', 2.80, 80, 'active'),
('8850123456789', 'Sample Snack Pack', 'Crispy snack pack - demo item', 'Snacks', 5.90, 45, 'active'),
('1234567890128', 'Demo Widget A', 'Generic widget for scanner demos', 'Electronics', 29.99, 15, 'active'),
('9780141036144', 'Sample Book', 'Demo ISBN product entry', 'Books', 18.00, 10, 'active')
ON DUPLICATE KEY UPDATE name = VALUES(name);
