-- Sacred Stone Inventory Management System Database Schema
-- Version 1.0
-- Date: December 16, 2025

-- Create database
CREATE DATABASE IF NOT EXISTS stoneshop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE stoneshop_db;

-- Drop existing tables if they exist
DROP TABLE IF EXISTS sales_transactions;
DROP TABLE IF EXISTS stones;

-- Stones inventory table
CREATE TABLE stones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    stone_code VARCHAR(50) NOT NULL UNIQUE,
    stone_name VARCHAR(255) NOT NULL,
    cost_price DECIMAL(10, 2) NOT NULL,
    selling_price DECIMAL(10, 2) NOT NULL,
    sale_status ENUM('Not Sold', 'Sold') DEFAULT 'Not Sold',
    image_filename VARCHAR(255) NOT NULL,
    origin_info TEXT,
    metaphysical_info TEXT,
    chakra_info TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    sold_at DATETIME NULL,
    INDEX idx_stone_code (stone_code),
    INDEX idx_sale_status (sale_status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Sales transactions table for audit trail
CREATE TABLE sales_transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    stone_id INT NOT NULL,
    stone_code VARCHAR(50) NOT NULL,
    stone_name VARCHAR(255) NOT NULL,
    cost_price DECIMAL(10, 2) NOT NULL,
    selling_price DECIMAL(10, 2) NOT NULL,
    profit DECIMAL(10, 2) NOT NULL,
    sale_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (stone_id) REFERENCES stones(id) ON DELETE CASCADE,
    INDEX idx_sale_date (sale_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create system settings table for configuration
CREATE TABLE system_settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default settings
INSERT INTO system_settings (setting_key, setting_value) VALUES
('max_inventory_items', '3000'),
('image_max_width', '800'),
('image_max_height', '800'),
('image_quality', '85'),
('system_version', '1.0');

-- Create view for sales statistics
CREATE VIEW v_sales_statistics AS
SELECT 
    COUNT(*) as total_stones_sold,
    SUM(selling_price) as total_revenue,
    SUM(cost_price) as total_cost,
    SUM(profit) as total_profit
FROM sales_transactions;

-- Create view for inventory summary
CREATE VIEW v_inventory_summary AS
SELECT 
    COUNT(*) as total_stones,
    SUM(CASE WHEN sale_status = 'Not Sold' THEN 1 ELSE 0 END) as unsold_count,
    SUM(CASE WHEN sale_status = 'Sold' THEN 1 ELSE 0 END) as sold_count,
    SUM(CASE WHEN sale_status = 'Not Sold' THEN cost_price ELSE 0 END) as unsold_inventory_value,
    SUM(CASE WHEN sale_status = 'Not Sold' THEN selling_price ELSE 0 END) as potential_revenue
FROM stones;
