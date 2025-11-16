-- Fokus Takip Veritabanı Şeması - Doğru Sıralama
-- Yabancı anahtar (foreign key) hatalarını önlemek için tablolar bağımlılık sırasına göre düzenlenmiştir.

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

-- Seviye 0: Bağımsız Tablolar

DROP TABLE IF EXISTS `customers`;
CREATE TABLE `customers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `tax_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `tax_number` (`tax_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `customers` (`id`, `name`, `email`, `phone`, `address`, `tax_number`, `created_at`) VALUES
(1,	'ABC Teknoloji A.Ş.',	'info@abcteknoloji.com',	'02121234567',	'Teknopark İstanbul No:1/A, Pendik, İstanbul',	'1112223334',	'2024-05-20 09:00:00'),
(2,	'Sağlam Gıda Ltd. Şti.',	'muhasebe@saglamgida.com',	'03129876543',	'Gıda Toptancıları Sitesi, Ankara',	'4445556667',	'2024-05-21 11:30:00');

DROP TABLE IF EXISTS `technicians`;
CREATE TABLE `technicians` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `technicians` (`id`, `name`, `is_active`, `created_at`) VALUES
(1,	'Ahmet Yılmaz',	1,	'2024-05-20 08:00:00'),
(2,	'Ayşe Kaya',	1,	'2024-05-20 08:00:00');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `username`, `password`, `email`, `created_at`) VALUES
(1,	'admin',	'$2y$10$Y.1J0.C7.6gH/9j5J8e.e.5kL4f.X/E9.s.p./W.3.w.Jg3.I.1e',	'admin@fokus.local',	'2024-05-20 07:00:00');

DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`id`, `name`) VALUES
(1,	'Admin'),
(2,	'Technician'),
(3,	'User');

DROP TABLE IF EXISTS `catalog_items`;
CREATE TABLE `catalog_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `part_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `part_number` (`part_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `catalog_items` (`id`, `name`, `description`, `part_number`, `price`) VALUES
(1,	'Filtre Seti Tip A',	'Standart bakım için hava ve yağ filtresi',	'FLT-A-001',	150.00),
(2,	'Anakart Model X',	'Model X cihazlar için yedek ana kart',	'MB-X-001',	1250.00),
(3,	'Güç Kaynağı 150W',	'150W güç kaynağı ünitesi',	'PSU-150',	450.00);

DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `setting_value` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES
(1,	'company_name',	'Fokus Servis Takip'),
(2,	'records_per_page',	'25'),
(3,	'smtp_host',	'smtp.example.com'),
(4,	'smtp_port',	'587'),
(5,	'smtp_user',	'user@example.com'),
(6,	'smtp_pass',	'password'),
(7,	'smtp_secure',	'tls');


-- Seviye 1: Seviye 0'a Bağımlı Tablolar

DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `customer_id` int NOT NULL,
  `model` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `serial_number` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `install_date` date DEFAULT NULL,
  `warranty_end_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `serial_number` (`serial_number`),
  KEY `customer_id` (`customer_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `products` (`id`, `customer_id`, `model`, `serial_number`, `install_date`, `warranty_end_date`, `created_at`) VALUES
(1,	1,	'Model X-PRO',	'SN-12345',	'2023-01-15',	'2025-01-14',	'2024-05-20 09:30:00'),
(2,	2,	'Soğutucu Z-500',	'SN-67890',	'2022-11-20',	'2024-11-19',	'2024-05-21 11:45:00');

DROP TABLE IF EXISTS `user_roles`;
CREATE TABLE `user_roles` (
  `user_id` int NOT NULL,
  `role_id` int NOT NULL,
  PRIMARY KEY (`user_id`,`role_id`),
  KEY `role_id` (`role_id`),
  CONSTRAINT `user_roles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_roles_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `user_roles` (`user_id`, `role_id`) VALUES
(1,	1);

DROP TABLE IF EXISTS `stock_levels`;
CREATE TABLE `stock_levels` (
  `id` int NOT NULL AUTO_INCREMENT,
  `catalog_item_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '0',
  `last_updated` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `catalog_item_id` (`catalog_item_id`),
  CONSTRAINT `stock_levels_ibfk_1` FOREIGN KEY (`catalog_item_id`) REFERENCES `catalog_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `stock_levels` (`id`, `catalog_item_id`, `quantity`, `last_updated`) VALUES
(1,	1,	50,	'2024-05-22 14:00:00'),
(2,	2,	10,	'2024-05-22 14:00:00'),
(3,	3,	25,	'2024-05-22 14:00:00');

DROP TABLE IF EXISTS `stock_movements`;
CREATE TABLE `stock_movements` (
  `id` int NOT NULL AUTO_INCREMENT,
  `catalog_item_id` int NOT NULL,
  `type` enum('Giriş','Satış/Çıkış','İade','Düzeltme') COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int NOT NULL,
  `customer_id` int DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `timestamp` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `catalog_item_id` (`catalog_item_id`),
  KEY `customer_id` (`customer_id`),
  CONSTRAINT `stock_movements_ibfk_1` FOREIGN KEY (`catalog_item_id`) REFERENCES `catalog_items` (`id`),
  CONSTRAINT `stock_movements_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE `activity_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_id` int DEFAULT NULL,
  `target_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `timestamp` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Seviye 2: Seviye 1'e Bağımlı Tablolar

DROP TABLE IF EXISTS `contracts`;
CREATE TABLE `contracts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `customer_id` int NOT NULL,
  `product_id` int DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('Aktif','Süresi Doldu','İptal Edildi') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Aktif',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `contracts_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `contracts_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `contracts` (`id`, `customer_id`, `product_id`, `title`, `start_date`, `end_date`, `status`, `notes`, `created_at`) VALUES
(1,	1,	1,	'Yıllık Bakım Anlaşması',	'2024-01-01',	'2024-12-31',	'Aktif',	'Yılda 2 periyodik bakım içerir.',	'2024-05-20 10:00:00');

DROP TABLE IF EXISTS `tickets`;
CREATE TABLE `tickets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `customer_id` int NOT NULL,
  `product_id` int DEFAULT NULL,
  `technician_id` int DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Açık','Atandı','Beklemede','Çözüldü','Kapatıldı') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Açık',
  `priority` enum('Düşük','Orta','Yüksek','Acil') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Orta',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `appointment_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customer_id` (`customer_id`),
  KEY `technician_id` (`technician_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `tickets_ibfk_1` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `tickets_ibfk_2` FOREIGN KEY (`technician_id`) REFERENCES `technicians` (`id`),
  CONSTRAINT `tickets_ibfk_3` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tickets` (`id`, `customer_id`, `product_id`, `technician_id`, `title`, `description`, `status`, `priority`, `created_at`, `updated_at`, `appointment_date`) VALUES
(1,	1,	1,	1,	'Cihaz açılmıyor',	'Model X-PRO cihaz dün akşamdan beri açılmıyor. Güç ışığı yanmıyor.',	'Atandı',	'Yüksek',	'2024-05-22 09:00:00',	'2024-05-22 10:15:00',	'2024-05-23 14:00:00'),
(2,	2,	2,	NULL,	'Periyodik Bakım Talebi',	'Soğutucu Z-500 için yıllık periyodik bakım talep ediyoruz.',	'Açık',	'Orta',	'2024-05-22 11:00:00',	'2024-05-22 11:00:00',	NULL);

-- Seviye 3: Seviye 2'ye Bağımlı Tablolar

DROP TABLE IF EXISTS `maintenance_records`;
CREATE TABLE `maintenance_records` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL,
  `technician_id` int NOT NULL,
  `ticket_id` int DEFAULT NULL,
  `maintenance_date` date NOT NULL,
  `duration_minutes` int DEFAULT NULL,
  `cost` decimal(10,2) DEFAULT '0.00',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  KEY `technician_id` (`technician_id`),
  KEY `ticket_id` (`ticket_id`),
  CONSTRAINT `maintenance_records_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `maintenance_records_ibfk_2` FOREIGN KEY (`technician_id`) REFERENCES `technicians` (`id`),
  CONSTRAINT `maintenance_records_ibfk_3` FOREIGN KEY (`ticket_id`) REFERENCES `tickets` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


SET foreign_key_checks = 1;
