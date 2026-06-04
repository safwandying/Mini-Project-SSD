-- ============================================================
-- SecureShop MySQL Database Dump
-- IKB21503 Secure Software Development — UniKL MIIT
-- 
-- HOW TO IMPORT:
--   Option 1 (HeidiSQL):  Open HeidiSQL → File → Run SQL File
--   Option 2 (terminal):  mysql -u root secureshop < secureshop_database.sql
--   Option 3 (phpMyAdmin): Import tab → choose this file
--
-- IMPORTANT: Create the database first:
--   CREATE DATABASE secureshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- ============================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- ============================================================
-- TABLE: users
-- OWASP ASVS V2 — Passwords stored as bcrypt hashes (never plaintext)
-- ============================================================
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id`                bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`              varchar(100) NOT NULL,
  `email`             varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password`          varchar(255) NOT NULL COMMENT 'bcrypt hash — NEVER plaintext',
  `role`              enum('admin','user') NOT NULL DEFAULT 'user',
  `is_active`         tinyint(1) NOT NULL DEFAULT 1,
  `remember_token`    varchar(100) DEFAULT NULL,
  `created_at`        timestamp NULL DEFAULT NULL,
  `updated_at`        timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed users
-- Passwords are bcrypt hashed:
--   admin@secureshop.com  → Admin@1234!
--   user@secureshop.com   → User@1234!
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin SecureShop', 'admin@secureshop.com', '2025-01-01 00:00:00', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, NULL, '2025-01-01 00:00:00', '2025-01-01 00:00:00'),
(2, 'John Doe',          'user@secureshop.com',  '2025-02-15 00:00:00', '$2y$12$TKh8H1.PfunDj14wELNfKuRqZPWfoIkmoTWwhehMoDs5dhT9tYHZS', 'user',  1, NULL, '2025-02-15 00:00:00', '2025-02-15 00:00:00');

-- ============================================================
-- TABLE: password_reset_tokens
-- ============================================================
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email`      varchar(255) NOT NULL,
  `token`      varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: sessions
-- OWASP ASVS V2.1 — Server-side session storage (not cookies)
-- ============================================================
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id`            varchar(255) NOT NULL,
  `user_id`       bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address`    varchar(45) DEFAULT NULL,
  `user_agent`    text DEFAULT NULL,
  `payload`       longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: products
-- OWASP ASVS V5 — Input validated before insert
-- File uploads stored outside webroot as UUID filenames
-- ============================================================
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id`          bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`        varchar(200) NOT NULL,
  `description` text NOT NULL,
  `price`       decimal(10,2) NOT NULL,
  `stock`       int(10) UNSIGNED NOT NULL DEFAULT 0,
  `category`    enum('electronics','clothing','books','food','home','other') NOT NULL,
  `image_path`  varchar(255) DEFAULT NULL COMMENT 'UUID filename — original name discarded for security',
  `is_active`   tinyint(1) NOT NULL DEFAULT 1,
  `created_at`  timestamp NULL DEFAULT NULL,
  `updated_at`  timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `products_active_category` (`is_active`, `category`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `products` (`id`, `name`, `description`, `price`, `stock`, `category`, `image_path`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Wireless Noise-Cancelling Headphones', 'Premium headphones with active noise cancellation, 30-hour battery life, and comfortable over-ear design. Compatible with all Bluetooth devices.', 299.99, 50, 'electronics', NULL, 1, '2025-01-10 09:00:00', '2025-01-10 09:00:00'),
(2, 'Mechanical Gaming Keyboard',           'RGB backlit mechanical keyboard with Cherry MX switches, N-key rollover, and aircraft-grade aluminium frame. Ideal for gaming and programming.', 149.99, 30, 'electronics', NULL, 1, '2025-01-12 10:00:00', '2025-01-12 10:00:00'),
(3, 'Ergonomic Wireless Mouse',             'Wireless ergonomic mouse with 8 programmable buttons, 4000 DPI precision sensor, and 70-hour battery life.', 79.99, 80, 'electronics', NULL, 1, '2025-01-15 11:00:00', '2025-01-15 11:00:00'),
(4, 'Classic Fit Cotton T-Shirt',           'Soft 100% organic cotton t-shirt, pre-shrunk and machine washable. Available in multiple colours and all standard sizes.', 24.99, 200, 'clothing',   NULL, 1, '2025-02-01 09:00:00', '2025-02-01 09:00:00'),
(5, 'The Clean Coder',                      'A code of conduct for professional programmers by Robert C. Martin. Essential reading for every software developer serious about their craft.', 39.99, 75, 'books',       NULL, 1, '2025-02-05 10:00:00', '2025-02-05 10:00:00'),
(6, 'Single-Origin Coffee Beans 1kg',       'Colombian Arabica beans, medium roast, single origin. Best for espresso, pour-over, and French press brewing methods.', 54.99, 100, 'food',        NULL, 1, '2025-02-10 11:00:00', '2025-02-10 11:00:00'),
(7, 'Ergonomic Office Chair',               'Fully adjustable lumbar support, breathable mesh back, 4D armrests, and multi-tilt mechanism. Certified for 8-hour workdays.', 499.00, 12, 'home',        NULL, 1, '2025-02-15 09:00:00', '2025-02-15 09:00:00'),
(8, 'Smart Desk LED Lamp',                  'USB-C powered lamp with 5 colour temperatures, touch dimmer, built-in wireless phone charger base, and auto-brightness sensor.', 89.99, 60, 'home',        NULL, 1, '2025-02-20 10:00:00', '2025-02-20 10:00:00');

-- ============================================================
-- TABLE: orders
-- OWASP ASVS V4 — user_id FK prevents IDOR (always scoped to Auth user)
-- ============================================================
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id`           bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`      bigint(20) UNSIGNED NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status`       enum('pending','processing','completed','cancelled') NOT NULL DEFAULT 'pending',
  `notes`        text DEFAULT NULL,
  `created_at`   timestamp NULL DEFAULT NULL,
  `updated_at`   timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `orders_user_status` (`user_id`, `status`),
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1001, 2, 449.97, 'completed', NULL,                          '2025-05-10 14:22:00', '2025-05-12 09:00:00'),
(1002, 2, 149.99, 'processing', 'Please gift wrap the item.', '2025-05-28 16:45:00', '2025-05-28 16:45:00');

-- ============================================================
-- TABLE: order_items
-- ============================================================
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id`         bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id`   bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity`   int(10) UNSIGNED NOT NULL,
  `unit_price` decimal(10,2) NOT NULL COMMENT 'Price snapshot at time of order',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id` (`order_id`),
  CONSTRAINT `order_items_order_id_foreign`   FOREIGN KEY (`order_id`)   REFERENCES `orders` (`id`)   ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `unit_price`, `created_at`, `updated_at`) VALUES
(1, 1001, 1, 1, 299.99, '2025-05-10 14:22:00', '2025-05-10 14:22:00'),
(2, 1001, 4, 1, 24.99,  '2025-05-10 14:22:00', '2025-05-10 14:22:00'),
(3, 1001, 6, 2, 54.99,  '2025-05-10 14:22:00', '2025-05-10 14:22:00'),
(4, 1002, 2, 1, 149.99, '2025-05-28 16:45:00', '2025-05-28 16:45:00');

-- ============================================================
-- TABLE: audit_logs
-- OWASP ASVS V7 — Logging & Monitoring
-- Sensitive data (passwords, tokens) is NEVER stored here
-- ============================================================
DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE `audit_logs` (
  `id`          bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`     bigint(20) UNSIGNED DEFAULT NULL COMMENT 'NULL for guest/failed login events',
  `event`       varchar(100) NOT NULL,
  `description` text NOT NULL COMMENT 'Human-readable — NO passwords or tokens ever stored',
  `ip_address`  varchar(45) DEFAULT NULL,
  `user_agent`  varchar(255) DEFAULT NULL,
  `created_at`  timestamp NULL DEFAULT NULL,
  `updated_at`  timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_event_created` (`event`, `created_at`),
  KEY `audit_logs_user_created`  (`user_id`, `created_at`),
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `audit_logs` (`id`, `user_id`, `event`, `description`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES
(1,  1,    'user_registered',       'Admin account created during system setup',                  '127.0.0.1',   'Setup Script',     '2025-01-01 00:00:00', '2025-01-01 00:00:00'),
(2,  2,    'user_registered',       'New user registered: user@secureshop.com',                  '192.168.1.10', 'Mozilla/5.0',      '2025-02-15 10:00:00', '2025-02-15 10:00:00'),
(3,  2,    'login_success',         'User logged in: user@secureshop.com',                       '192.168.1.10', 'Mozilla/5.0',      '2025-05-10 14:00:00', '2025-05-10 14:00:00'),
(4,  NULL, 'login_failed',          'Failed login attempt for email: hacker@evil.com',            '10.0.0.99',   'curl/7.68.0',      '2025-05-28 08:12:01', '2025-05-28 08:12:01'),
(5,  NULL, 'login_failed',          'Failed login attempt for email: hacker@evil.com',            '10.0.0.99',   'curl/7.68.0',      '2025-05-28 08:12:04', '2025-05-28 08:12:04'),
(6,  NULL, 'login_rate_limited',    'Rate limit hit: 5 attempts for hacker@evil.com',             '10.0.0.99',   'curl/7.68.0',      '2025-05-28 08:12:05', '2025-05-28 08:12:05'),
(7,  1,    'product_created',       'Admin created product [1]: Wireless Noise-Cancelling Headphones', '127.0.0.1', 'Mozilla/5.0',   '2025-01-10 09:00:00', '2025-01-10 09:00:00'),
(8,  1,    'product_created',       'Admin created product [2]: Mechanical Gaming Keyboard',      '127.0.0.1',   'Mozilla/5.0',      '2025-01-12 10:00:00', '2025-01-12 10:00:00'),
(9,  2,    'order_placed',          'Order #1001 placed. Total: RM449.97',                        '192.168.1.10', 'Mozilla/5.0',     '2025-05-10 14:22:00', '2025-05-10 14:22:00'),
(10, 2,    'order_placed',          'Order #1002 placed. Total: RM149.99',                        '192.168.1.10', 'Mozilla/5.0',     '2025-05-28 16:45:00', '2025-05-28 16:45:00'),
(11, NULL, 'unauthorized_access',   'Non-admin user attempted to access admin route: admin/dashboard', '172.16.0.5', 'Mozilla/5.0', '2025-05-31 08:10:22', '2025-05-31 08:10:22'),
(12, 2,    'password_changed',      'User changed their password',                                '192.168.1.10', 'Mozilla/5.0',     '2025-06-01 09:45:33', '2025-06-01 09:45:33'),
(13, 1,    'order_status_updated',  'Order #1001 status changed to: completed',                   '127.0.0.1',   'Mozilla/5.0',      '2025-05-12 09:00:00', '2025-05-12 09:00:00');

-- ============================================================
-- TABLE: cache (Laravel default)
-- ============================================================
DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key`        varchar(255) NOT NULL,
  `value`      mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key`        varchar(255) NOT NULL,
  `owner`      varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: jobs (Laravel queue — optional)
-- ============================================================
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id`           bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue`        varchar(255) NOT NULL,
  `payload`      longtext NOT NULL,
  `attempts`     tinyint(3) UNSIGNED NOT NULL,
  `reserved_at`  int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at`   int(10) UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- VERIFY — run these after import to confirm data loaded:
-- SELECT COUNT(*) FROM users;        -- should be 2
-- SELECT COUNT(*) FROM products;     -- should be 8
-- SELECT COUNT(*) FROM orders;       -- should be 2
-- SELECT COUNT(*) FROM order_items;  -- should be 4
-- SELECT COUNT(*) FROM audit_logs;   -- should be 13
-- ============================================================
