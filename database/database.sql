-- ============================================================
-- AI eCommerce Database Schema
-- PHP 8+ | MySQL 5.7+ / MariaDB 10.3+
-- ============================================================

CREATE DATABASE IF NOT EXISTS `ai_ecommerce`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `ai_ecommerce`;

-- Drop in reverse dependency order
DROP TABLE IF EXISTS `chat_history`;
DROP TABLE IF EXISTS `reviews`;
DROP TABLE IF EXISTS `order_items`;
DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `cart`;
DROP TABLE IF EXISTS `coupons`;
DROP TABLE IF EXISTS `products`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `settings`;
DROP TABLE IF EXISTS `users`;

-- ── Users ────────────────────────────────────────────────────
CREATE TABLE `users` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `name`       VARCHAR(100) NOT NULL,
  `email`      VARCHAR(100) NOT NULL UNIQUE,
  `phone`      VARCHAR(20) DEFAULT NULL,
  `password`   TEXT NOT NULL,
  `role`       ENUM('user','admin') DEFAULT 'user',
  `address`    TEXT DEFAULT NULL,
  `city`       VARCHAR(100) DEFAULT NULL,
  `state`      VARCHAR(100) DEFAULT NULL,
  `pincode`    VARCHAR(10) DEFAULT NULL,
  `avatar`     VARCHAR(255) DEFAULT NULL,
  `is_active`  TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_email` (`email`),
  INDEX `idx_role` (`role`)
) ENGINE=InnoDB;

-- ── Categories ───────────────────────────────────────────────
CREATE TABLE `categories` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `category_name` VARCHAR(100) NOT NULL,
  `slug`          VARCHAR(120) NOT NULL UNIQUE,
  `description`   TEXT DEFAULT NULL,
  `image`         VARCHAR(255) DEFAULT NULL,
  `is_active`     TINYINT(1) DEFAULT 1,
  `created_at`    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── Products ─────────────────────────────────────────────────
CREATE TABLE `products` (
  `id`          INT AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT DEFAULT NULL,
  `name`        VARCHAR(255) NOT NULL,
  `slug`        VARCHAR(280) NOT NULL UNIQUE,
  `description` TEXT DEFAULT NULL,
  `price`       DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `sale_price`  DECIMAL(10,2) DEFAULT NULL,
  `stock`       INT NOT NULL DEFAULT 0,
  `sku`         VARCHAR(50) DEFAULT NULL,
  `brand`       VARCHAR(100) DEFAULT NULL,
  `image`       VARCHAR(255) DEFAULT NULL,
  `images`      JSON DEFAULT NULL,
  `rating`      DECIMAL(2,1) DEFAULT 0.0,
  `is_featured` TINYINT(1) DEFAULT 0,
  `is_active`   TINYINT(1) DEFAULT 1,
  `created_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at`  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_category` (`category_id`),
  INDEX `idx_slug` (`slug`),
  INDEX `idx_featured` (`is_featured`),
  INDEX `idx_active` (`is_active`),
  INDEX `idx_price` (`price`),
  CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ── Cart ─────────────────────────────────────────────────────
CREATE TABLE `cart` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT DEFAULT NULL,
  `session_id` VARCHAR(128) DEFAULT NULL,
  `product_id` INT NOT NULL,
  `quantity`   INT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_user` (`user_id`),
  INDEX `idx_session` (`session_id`),
  CONSTRAINT `fk_cart_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cart_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── Coupons ──────────────────────────────────────────────────
CREATE TABLE `coupons` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `code`       VARCHAR(50) NOT NULL UNIQUE,
  `type`       ENUM('percent','fixed') DEFAULT 'percent',
  `value`      DECIMAL(10,2) NOT NULL DEFAULT 0,
  `min_order`  DECIMAL(10,2) DEFAULT 0,
  `max_uses`   INT DEFAULT NULL,
  `used_count` INT DEFAULT 0,
  `expires_at` DATE DEFAULT NULL,
  `is_active`  TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ── Orders ───────────────────────────────────────────────────
CREATE TABLE `orders` (
  `id`              INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`         INT NOT NULL,
  `order_number`    VARCHAR(30) NOT NULL UNIQUE,
  `subtotal`        DECIMAL(10,2) NOT NULL DEFAULT 0,
  `discount`        DECIMAL(10,2) DEFAULT 0,
  `delivery_charge` DECIMAL(10,2) DEFAULT 0,
  `total_amount`    DECIMAL(10,2) NOT NULL DEFAULT 0,
  `coupon_code`     VARCHAR(50) DEFAULT NULL,
  `payment_method`  VARCHAR(50) DEFAULT 'cod',
  `payment_status`  ENUM('pending','paid','failed','refunded') DEFAULT 'pending',
  `order_status`    ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
  `shipping_name`   VARCHAR(100) DEFAULT NULL,
  `shipping_phone`  VARCHAR(20) DEFAULT NULL,
  `shipping_address` TEXT DEFAULT NULL,
  `shipping_city`   VARCHAR(100) DEFAULT NULL,
  `shipping_state`  VARCHAR(100) DEFAULT NULL,
  `shipping_pincode` VARCHAR(10) DEFAULT NULL,
  `notes`           TEXT DEFAULT NULL,
  `created_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_user` (`user_id`),
  INDEX `idx_order_number` (`order_number`),
  INDEX `idx_status` (`order_status`),
  INDEX `idx_payment` (`payment_status`),
  CONSTRAINT `fk_order_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── Order Items ──────────────────────────────────────────────
CREATE TABLE `order_items` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `order_id`   INT NOT NULL,
  `product_id` INT NOT NULL,
  `quantity`   INT NOT NULL DEFAULT 1,
  `price`      DECIMAL(10,2) NOT NULL,
  `total`      DECIMAL(10,2) NOT NULL,
  CONSTRAINT `fk_item_order` FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_item_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── Reviews ──────────────────────────────────────────────────
CREATE TABLE `reviews` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT NOT NULL,
  `product_id` INT NOT NULL,
  `rating`     TINYINT NOT NULL DEFAULT 5,
  `comment`    TEXT DEFAULT NULL,
  `is_active`  TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_product` (`product_id`),
  CONSTRAINT `fk_review_user` FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_review_product` FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ── Settings ─────────────────────────────────────────────────
CREATE TABLE `settings` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `setting_key`   VARCHAR(100) NOT NULL UNIQUE,
  `setting_value` TEXT DEFAULT NULL
) ENGINE=InnoDB;

-- ── Chat History ─────────────────────────────────────────────
CREATE TABLE `chat_history` (
  `id`         INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`    INT DEFAULT NULL,
  `session_id` VARCHAR(128) DEFAULT NULL,
  `role`       ENUM('user','assistant') NOT NULL,
  `message`    TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_user` (`user_id`),
  INDEX `idx_session` (`session_id`)
) ENGINE=InnoDB;

-- ============================================================
-- SEED DATA
-- ============================================================

-- Admin user (password: admin123)
INSERT INTO `users` (`name`, `email`, `phone`, `password`, `role`) VALUES
('Admin', 'admin@admin.com', '9999999999', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Demo User', 'user@demo.com', '8888888888', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

-- Categories
INSERT INTO `categories` (`category_name`, `slug`, `description`) VALUES
('Electronics',    'electronics',    'Smartphones, Laptops, Gadgets & Accessories'),
('Fashion',        'fashion',        'Clothing, Shoes & Accessories for Men & Women'),
('Home & Living',  'home-living',    'Furniture, Décor & Kitchen Essentials'),
('Books',          'books',          'Fiction, Non-Fiction, Educational & More'),
('Sports',         'sports',         'Fitness Equipment, Sportswear & Accessories'),
('Beauty',         'beauty',         'Skincare, Makeup & Personal Care');

-- Products
INSERT INTO `products` (`category_id`, `name`, `slug`, `description`, `price`, `sale_price`, `stock`, `sku`, `brand`, `is_featured`, `rating`) VALUES
(1, 'iPhone 15 Pro Max',       'iphone-15-pro-max',       'Apple iPhone 15 Pro Max with A17 Pro chip, 256GB storage, titanium design, and 48MP camera system.', 134900.00, 129900.00, 25, 'APL-IP15PM', 'Apple', 1, 4.8),
(1, 'Samsung Galaxy S24 Ultra', 'samsung-galaxy-s24-ultra', 'Samsung Galaxy S24 Ultra with Snapdragon 8 Gen 3, S Pen, 200MP camera, and AI features.', 129999.00, 119999.00, 30, 'SAM-S24U', 'Samsung', 1, 4.7),
(1, 'MacBook Air M3',          'macbook-air-m3',          'Apple MacBook Air with M3 chip, 15-inch Liquid Retina display, 8GB RAM, 256GB SSD.', 134900.00, 124900.00, 15, 'APL-MBA-M3', 'Apple', 1, 4.9),
(1, 'Sony WH-1000XM5',         'sony-wh-1000xm5',        'Premium wireless noise-cancelling headphones with 30-hour battery life and LDAC support.', 29990.00, 24990.00, 50, 'SNY-WH5', 'Sony', 1, 4.6),
(1, 'iPad Air M2',             'ipad-air-m2',             'Apple iPad Air with M2 chip, 11-inch Liquid Retina display, Apple Pencil support.', 69900.00, 64900.00, 20, 'APL-IPADM2', 'Apple', 0, 4.5),
(2, 'Nike Air Max 270',        'nike-air-max-270',        'Iconic Nike Air Max with 270-degree Air unit for all-day comfort and style.', 13995.00, 9997.00, 45, 'NK-AM270', 'Nike', 1, 4.4),
(2, 'Levi\'s 501 Original Jeans','levis-501-original',    'Classic straight-fit jeans with signature Levi\'s quality and timeless style.', 4599.00, 3499.00, 60, 'LV-501', 'Levi\'s', 0, 4.3),
(2, 'Ray-Ban Aviator Classic',  'rayban-aviator-classic',  'Iconic Ray-Ban Aviator sunglasses with gold frame and green classic G-15 lenses.', 15490.00, 12990.00, 35, 'RB-AVI', 'Ray-Ban', 1, 4.7),
(3, 'IKEA KALLAX Shelf Unit',   'ikea-kallax-shelf',       'Versatile shelf unit with 4x4 compartments, perfect for organizing books, décor, and storage boxes.', 12990.00, 9990.00, 20, 'IK-KALLAX', 'IKEA', 0, 4.2),
(3, 'Dyson V15 Detect',        'dyson-v15-detect',        'Cordless vacuum with laser dust detection, HEPA filtration, and 60-min runtime.', 62900.00, 54900.00, 12, 'DY-V15', 'Dyson', 1, 4.8),
(4, 'Atomic Habits',           'atomic-habits',           'By James Clear. Transform your life with tiny changes. #1 New York Times Bestseller.', 599.00, 399.00, 100, 'BK-AH', 'Penguin', 1, 4.9),
(4, 'The Psychology of Money', 'psychology-of-money',     'By Morgan Housel. Timeless lessons on wealth, greed, and happiness.', 499.00, 349.00, 80, 'BK-POM', 'Jaico', 0, 4.7),
(5, 'Nike Dri-FIT Running Tee','nike-dri-fit-tee',        'Moisture-wicking running t-shirt with breathable mesh panels.', 2495.00, 1795.00, 70, 'NK-DFT', 'Nike', 0, 4.3),
(5, 'Fitbit Charge 6',        'fitbit-charge-6',         'Advanced fitness tracker with built-in GPS, heart rate, stress management, and Google integration.', 14999.00, 12999.00, 40, 'FB-CH6', 'Fitbit', 1, 4.5),
(6, 'The Ordinary Niacinamide','the-ordinary-niacinamide','10% Niacinamide + 1% Zinc serum for blemish-prone skin. Vegan and cruelty-free.', 690.00, 590.00, 90, 'TO-NIA', 'The Ordinary', 0, 4.6),
(6, 'MAC Ruby Woo Lipstick',  'mac-ruby-woo',            'Iconic retro matte lipstick in the universally flattering Ruby Woo shade.', 1950.00, 1750.00, 55, 'MAC-RW', 'MAC', 1, 4.8);

-- Coupons
INSERT INTO `coupons` (`code`, `type`, `value`, `min_order`, `max_uses`, `expires_at`) VALUES
('WELCOME10',  'percent', 10.00, 500.00,  1000, '2027-12-31'),
('FLAT200',    'fixed',   200.00, 1500.00, 500,  '2027-12-31'),
('SAVE15',     'percent', 15.00, 2000.00,  300,  '2027-06-30');

-- Settings
INSERT INTO `settings` (`setting_key`, `setting_value`) VALUES
('site_name',            'ShopVibe'),
('site_tagline',         'AI-Powered Shopping Experience'),
('currency',             'INR'),
('currency_symbol',      '₹'),
('delivery_charge',      '49'),
('free_delivery_above',  '499'),
('commission_percent',   '5'),
('contact_email',        'support@shopvibe.com'),
('contact_phone',        '+91 98765 43210'),
('razorpay_key_id',      ''),
('razorpay_key_secret',  ''),
('stripe_public_key',    ''),
('stripe_secret_key',    ''),
('ai_provider',          'claude'),
('ai_api_key',           ''),
('ai_model',             'claude-sonnet-4-20250514');
