CREATE DATABASE IF NOT EXISTS makoda_textile_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE makoda_textile_db;

-- 1. CATEGORY CLASSIFICATIONS ARRAY STORAGE
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. FABRIC INVENTORY TRACKING TABLE
CREATE TABLE IF NOT EXISTS inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category_id INT NULL,
    qty INT NOT NULL DEFAULT 0,
    price DECIMAL(12, 2) NOT NULL DEFAULT 0.00,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- INITIAL PRE-POPULATION MATRICES
INSERT IGNORE INTO categories (id, name) VALUES 
(1, 'Getzner Shadda'),
(2, 'Cashmere & Wools'),
(3, 'Wagambari'),
(4, 'Bazin Riche');

INSERT IGNORE INTO inventory (name, category_id, qty, price) VALUES
('Premium White Getzner', 1, 45, 120000.00),
('GK Wool Super 140s', 2, 28, 85000.00),
('Wagambari Brocade Deluxe', 3, 60, 150000.00),
('Soft Royal Cashmere Fabric', 2, 35, 95000.00),
('Bazin Riche Guinea Brocade', 4, 80, 55000.00);
