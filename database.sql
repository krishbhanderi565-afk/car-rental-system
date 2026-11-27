-- ===================================================
-- Book My Car - Database Setup Script
-- Academic Project for College Demonstration
-- Database Name: car_rental_db
-- ===================================================

CREATE DATABASE IF NOT EXISTS `car_rental_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `car_rental_db`;

-- Drop tables if they already exist (to allow clean re-import)
DROP TABLE IF EXISTS `bookings`;
DROP TABLE IF EXISTS `contact_messages`;
DROP TABLE IF EXISTS `cars`;

-- ---------------------------------------------------
-- Table 1: cars
-- Stores available rental cars and their specifications
-- ---------------------------------------------------
CREATE TABLE `cars` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `brand` VARCHAR(100) NOT NULL,
  `category` VARCHAR(50) NOT NULL,
  `price_per_day` DECIMAL(10,2) NOT NULL,
  `fuel_type` VARCHAR(50) NOT NULL,
  `transmission` VARCHAR(50) NOT NULL,
  `seats` INT(11) NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `availability` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------
-- Table 2: bookings
-- Stores customer rental reservations
-- ---------------------------------------------------
CREATE TABLE `bookings` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `customer_name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `car_id` INT(11) NOT NULL,
  `pickup_date` DATE NOT NULL,
  `return_date` DATE NOT NULL,
  `total_days` INT(11) NOT NULL,
  `total_price` DECIMAL(10,2) NOT NULL,
  `message` TEXT DEFAULT NULL,
  `booking_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` VARCHAR(50) NOT NULL DEFAULT 'Pending',
  PRIMARY KEY (`id`),
  KEY `car_id` (`car_id`),
  CONSTRAINT `fk_bookings_cars` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------
-- Table 3: contact_messages
-- Stores feedback and inquiry messages from visitors
-- ---------------------------------------------------
CREATE TABLE `contact_messages` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `subject` VARCHAR(150) NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------
-- Sample Data for Table: cars (Imported Fleet by Category)
-- ---------------------------------------------------
INSERT INTO `cars` (`id`, `name`, `brand`, `category`, `price_per_day`, `fuel_type`, `transmission`, `seats`, `image`, `description`, `availability`) VALUES
(1, 'Maruti Suzuki Baleno', 'Maruti Suzuki', 'Hatchback', 1600.00, 'Petrol', 'Manual', 5, 'baleno.jpg', 'India\'s popular premium hatchback. Highly fuel-efficient, roomy cabin, 318L boot, and smooth handling ideal for city daily commuting and weekend getaways.', 1),
(2, 'Maruti Baleno Alpha', 'Maruti Suzuki', 'Hatchback', 1800.00, 'Petrol', 'Automatic', 5, 'baleno_alpha.jpg', 'Top-spec Baleno Alpha with SmartPlay Studio touchscreen, 360-degree camera, HUD display, automatic transmission, and plush dual-tone interior.', 1),
(3, 'Toyota Camry Hybrid', 'Toyota', 'Sedan', 3500.00, 'Petrol', 'Automatic', 5, 'camry.jpg', 'The benchmark executive luxury sedan. Powered by a refined self-charging hybrid powertrain, whisper-quiet cabin, ventilated seats, and unmatched highway comfort.', 1),
(4, 'Honda XR-V', 'Honda', 'SUV', 2400.00, 'Petrol', 'Automatic', 5, 'honda_xrv.jpg', 'Sporty, compact urban crossover SUV. Excellent visibility, responsive i-VTEC engine, panoramic sunroof, and versatile split-folding Magic Seats.', 1),
(5, 'MG HS Trophy', 'MG Motors', 'SUV', 2800.00, 'Petrol', 'Automatic', 5, 'mg_hs.jpg', 'Modern and dynamic SUV with sporty dual-tone interior, panoramic glass roof, 10-inch touchscreen infotainment, and comprehensive 5-star safety suite.', 1),
(6, 'Lexus NX 300', 'Lexus', 'SUV', 4800.00, 'Hybrid', 'Automatic', 5, 'lexus_nx.jpg', 'Striking Japanese luxury crossover SUV with signature spindle grille, Mark Levinson premium surround sound, hybrid all-wheel drive, and sumptuous leather craftsmanship.', 1),
(7, 'Audi Q3 Quattro', 'Audi', 'SUV', 5200.00, 'Petrol', 'Automatic', 5, 'audi_q3.jpg', 'German engineering at its finest. Turbocharged TFSI engine with legendary Quattro all-wheel drive, Audi Virtual Cockpit, dynamic handling, and refined road presence.', 1),
(8, 'Mercedes-Benz GLC AMG', 'Mercedes-Benz', 'SUV', 6500.00, 'Petrol', 'Automatic', 5, 'mercedes_glc.jpg', 'Performance luxury SUV combining athletic design with AMG styling, digital cockpit, MBUX voice assistant, and exhilarating twin-turbocharged acceleration.', 1),
(9, 'Toyota Fortuner Legender', 'Toyota', 'SUV', 4500.00, 'Diesel', 'Automatic', 7, 'fortuner.jpg', 'The reigning king of full-size SUVs in India. Dominant road presence, muscular 4x4 diesel torque, 7 captain seats, and unshakeable durability across any terrain.', 1),
(10, 'Toyota Hilux GR-Sport', 'Toyota', 'SUV', 4200.00, 'Diesel', 'Automatic', 5, 'hilux.jpg', 'The legendary unbreakable 4x4 off-road pickup SUV. Reinforced GR-Sport suspension, aggressive high-stance styling, and massive cargo carrying capability.', 1),
(11, 'Toyota Land Cruiser 300', 'Toyota', 'SUV', 9500.00, 'Diesel', 'Automatic', 7, 'land_cruiser.jpg', 'The ultimate flagship luxury 4WD SUV. Uncompromising VIP comfort, multi-terrain select, bulletproof reliability, and commanding authority on every journey.', 1),
(12, 'Mercedes-Benz G-Wagon G63', 'Mercedes-Benz', 'SUV', 14000.00, 'Petrol', 'Automatic', 5, 'gwagon.jpg', 'The iconic status symbol. Handcrafted twin-turbo V8 engine, triple differential locks, side-exit exhausts, and unmistakable timeless military-heritage styling.', 1),
(13, 'Toyota Alphard Executive', 'Toyota', 'MUV', 8000.00, 'Hybrid', 'Automatic', 7, 'alphard.jpg', 'Ultra-luxurious VIP multi-purpose lounge on wheels. Features first-class Ottoman reclining massage captain seats, power sliding doors, and ultra-quiet hybrid touring.', 1);
