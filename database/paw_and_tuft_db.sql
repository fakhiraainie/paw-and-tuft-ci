-- Paw & Tuft: Pet Cafe & Tufting Workshop Portal
-- Database: paw_and_tuft_db
-- Import this file into phpMyAdmin (http://localhost/phpmyadmin)

CREATE DATABASE IF NOT EXISTS `paw_and_tuft_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `paw_and_tuft_db`;

-- Drop tables in reverse dependency order for clean re-import
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `bookings`;
DROP TABLE IF EXISTS `facilities_instructors`;
DROP TABLE IF EXISTS `packages`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. Users Table
CREATE TABLE `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `role` ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
  `customer_type` ENUM('individual', 'corporate', 'family') NOT NULL DEFAULT 'individual',
  `company_name` VARCHAR(100) DEFAULT NULL,
  `family_size` INT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Packages Table
CREATE TABLE `packages` (
  `package_id` INT NOT NULL AUTO_INCREMENT,
  `package_name` VARCHAR(100) NOT NULL,
  `category` ENUM('Pet Cafe', 'Tufting', 'Combo') NOT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  `privileges` TEXT NOT NULL,
  `duration` VARCHAR(50) NOT NULL,
  `image_url` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`package_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Facilities, Instructors & Pets Table
CREATE TABLE `facilities_instructors` (
  `item_id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `type` ENUM('facility', 'instructor', 'pet') NOT NULL,
  `description` TEXT NOT NULL,
  `image_url` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`item_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Bookings Table
CREATE TABLE `bookings` (
  `booking_id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `package_id` INT NOT NULL,
  `booking_date` DATE NOT NULL,
  `time_slot` VARCHAR(50) NOT NULL,
  `pax` INT NOT NULL DEFAULT 1,
  `booking_status` ENUM('Pending', 'Confirmed', 'Completed', 'Cancelled') NOT NULL DEFAULT 'Pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`booking_id`),
  KEY `fk_bookings_user` (`user_id`),
  KEY `fk_bookings_package` (`package_id`),
  CONSTRAINT `fk_bookings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_bookings_package` FOREIGN KEY (`package_id`) REFERENCES `packages` (`package_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Payments Table
CREATE TABLE `payments` (
  `payment_id` INT NOT NULL AUTO_INCREMENT,
  `booking_id` INT NOT NULL,
  `amount` DECIMAL(10, 2) NOT NULL,
  `payment_method` ENUM('Mock FPX', 'Card', 'E-Wallet') NOT NULL DEFAULT 'Mock FPX',
  `payment_status` ENUM('Paid', 'Pending', 'Failed') NOT NULL DEFAULT 'Pending',
  `paid_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`payment_id`),
  KEY `fk_payments_booking` (`booking_id`),
  CONSTRAINT `fk_payments_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`booking_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- SAMPLE DUMMY DATA
-- Default password for all sample accounts below: password123
-- (Bcrypt hash generated via PHP password_hash)
-- ============================================================

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `phone`, `role`, `customer_type`, `company_name`, `family_size`, `created_at`) VALUES
(1, 'Admin Paw & Tuft', 'admin@pawandtuft.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '012-3456789', 'admin', 'individual', NULL, NULL, '2026-09-01 09:00:00'),
(2, 'Fakhira Ainie', 'fakhira@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '011-22334455', 'customer', 'individual', NULL, NULL, '2026-09-10 10:15:00'),
(3, 'Nur Suhaila', 'suhaila@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '013-99887766', 'customer', 'corporate', 'Kreatif Studio Sdn Bhd', NULL, '2026-09-18 14:20:00'),
(4, 'Aleeya Shafiqah', 'aleeya@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '017-55443322', 'customer', 'family', NULL, 4, '2026-10-02 11:30:00'),
(5, 'Noor Afiqah', 'afiqah@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '019-66778899', 'customer', 'individual', NULL, NULL, '2026-10-15 16:45:00'),
(6, 'Amirul Hakim', 'amirul@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '014-33221100', 'customer', 'corporate', 'TechNova Malaysia', NULL, '2026-11-05 09:50:00');

INSERT INTO `packages` (`package_id`, `package_name`, `category`, `price`, `privileges`, `duration`, `image_url`) VALUES
(1, 'Standard Cafe Pass', 'Pet Cafe', 35.00, 'Full access to the cozy pet cafe lounge, 1 complimentary artisan drink, and pet treat pack.', '1.5 Hours', 'images/pkg_standard.jpg'),
(2, 'Premium Tufting Workshop', 'Tufting', 160.00, '50x50cm tufting frame, unlimited acrylic yarn colors, guided instruction, gluing & finishing.', '3 Hours', 'images/pkg_premium.jpg'),
(3, 'Family Combo Bundle', 'Combo', 280.00, 'Entry for up to 4 pax: Pet cafe lounge access, 2 shared tufting frames, 4 drinks, and dessert platter.', '3.5 Hours', 'images/pkg_family.jpg');

INSERT INTO `facilities_instructors` (`item_id`, `name`, `type`, `description`, `image_url`) VALUES
(1, 'Main Tufting Studio', 'facility', 'Spacious, well-lit studio equipped with 12 ergonomic tufting frames and a full rainbow yarn wall.', 'images/facility_studio.jpg'),
(2, 'Cat & Pup Lounge', 'facility', 'Calm, sanitized play area designed for relaxing with our friendly resident pets while sipping coffee.', 'images/facility_lounge.jpg'),
(3, 'Hana Rahman', 'instructor', 'Lead tufting artist with 4 years of textile design experience, specializing in beginner-friendly rug art.', 'images/instructor_hana.jpg'),
(4, 'Danial Lee', 'instructor', 'Creative workshop coach who helps corporate teams and families bring custom designs to life.', 'images/instructor_danial.jpg'),
(5, 'Mochi (British Shorthair)', 'pet', 'Our gentle, fluffy grey tabby who loves quiet naps beside the cafe window.', 'images/pet_mochi.jpg'),
(6, 'Kopi (Toy Poodle)', 'pet', 'Playful and affectionate pup always eager to greet guests during afternoon sessions.', 'images/pet_kopi.jpg');

INSERT INTO `bookings` (`booking_id`, `user_id`, `package_id`, `booking_date`, `time_slot`, `pax`, `booking_status`, `created_at`) VALUES
(1, 2, 1, '2026-09-20', '10:00 AM - 11:30 AM', 1, 'Completed', '2026-09-12 10:00:00'),
(2, 3, 2, '2026-09-28', '02:00 PM - 05:00 PM', 2, 'Completed', '2026-09-20 14:30:00'),
(3, 4, 3, '2026-10-12', '10:00 AM - 01:30 PM', 4, 'Completed', '2026-10-05 09:15:00'),
(4, 5, 2, '2026-10-25', '02:00 PM - 05:00 PM', 1, 'Completed', '2026-10-18 11:20:00'),
(5, 6, 2, '2026-11-10', '02:00 PM - 05:00 PM', 3, 'Confirmed', '2026-11-05 12:10:00'),
(6, 2, 3, '2026-11-22', '10:00 AM - 01:30 PM', 4, 'Confirmed', '2026-11-15 15:40:00'),
(7, 4, 1, '2026-12-08', '04:00 PM - 05:30 PM', 2, 'Confirmed', '2026-12-01 10:05:00'),
(8, 5, 1, '2026-12-27', '10:00 AM - 11:30 AM', 1, 'Pending', '2026-12-20 18:00:00');

INSERT INTO `payments` (`payment_id`, `booking_id`, `amount`, `payment_method`, `payment_status`, `paid_at`) VALUES
(1, 1, 35.00, 'E-Wallet', 'Paid', '2026-09-12 10:05:00'),
(2, 2, 320.00, 'Mock FPX', 'Paid', '2026-09-20 14:35:00'),
(3, 3, 280.00, 'Card', 'Paid', '2026-10-05 09:20:00'),
(4, 4, 160.00, 'Mock FPX', 'Paid', '2026-10-18 11:25:00'),
(5, 5, 480.00, 'Mock FPX', 'Paid', '2026-11-05 12:15:00'),
(6, 6, 280.00, 'Card', 'Paid', '2026-11-15 15:45:00'),
(7, 7, 70.00, 'E-Wallet', 'Paid', '2026-12-01 10:10:00'),
(8, 8, 35.00, 'Mock FPX', 'Pending', NULL);
