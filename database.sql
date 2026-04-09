-- =====================================================
-- EV Charging Station Finder & Slot Booking System
-- Database Schema + Sample Data
-- =====================================================

CREATE DATABASE IF NOT EXISTS ev_charging_db;
USE ev_charging_db;

-- -----------------------------------------------------
-- Table: admins
-- -----------------------------------------------------
DROP TABLE IF EXISTS `bookings`;
DROP TABLE IF EXISTS `slots`;
DROP TABLE IF EXISTS `stations`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `admins`;

CREATE TABLE `admins` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Table: users
-- -----------------------------------------------------
CREATE TABLE `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `phone` VARCHAR(15) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Table: stations
-- -----------------------------------------------------
CREATE TABLE `stations` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) NOT NULL,
  `address` VARCHAR(255) NOT NULL,
  `latitude` DECIMAL(10, 8) NOT NULL,
  `longitude` DECIMAL(11, 8) NOT NULL,
  `charger_type` VARCHAR(100) NOT NULL,
  `price_per_hour` DECIMAL(10, 2) NOT NULL,
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Table: slots
-- -----------------------------------------------------
CREATE TABLE `slots` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `station_id` INT NOT NULL,
  `slot_date` DATE NOT NULL,
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `status` ENUM('available', 'booked') DEFAULT 'available',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`station_id`) REFERENCES `stations`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- -----------------------------------------------------
-- Table: bookings
-- -----------------------------------------------------
CREATE TABLE `bookings` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `station_id` INT NOT NULL,
  `slot_id` INT NOT NULL,
  `booking_date` DATE NOT NULL,
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `total_cost` DECIMAL(10, 2) NOT NULL,
  `status` ENUM('confirmed', 'cancelled') DEFAULT 'confirmed',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`station_id`) REFERENCES `stations`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`slot_id`) REFERENCES `slots`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- SAMPLE DATA
-- =====================================================

-- Admin (password: admin123)
INSERT INTO `admins` (`username`, `password`, `name`, `email`) VALUES
('admin', 'admin123', 'System Admin', 'admin@evcharge.com');

-- Users (passwords: admin123)
INSERT INTO `users` (`name`, `email`, `phone`, `password`) VALUES
('Rahul Sharma', 'rahul@example.com', '9876543210', 'admin123'),
('Priya Patel', 'priya@example.com', '9876543211', 'admin123'),
('Amit Kumar', 'amit@example.com', '9876543212', 'admin123');

-- Stations (Real coordinates in Indian cities)
INSERT INTO `stations` (`name`, `address`, `latitude`, `longitude`, `charger_type`, `price_per_hour`) VALUES
('GreenCharge Hub - Connaught Place', 'Block A, Connaught Place, New Delhi, 110001', 28.63280000, 77.21970000, 'CCS2 Fast Charger', 150.00),
('EV Power Station - Indiranagar', '100 Feet Road, Indiranagar, Bangalore, 560038', 12.97830000, 77.64080000, 'Type 2 AC Charger', 120.00),
('ChargePoint - Bandra West', 'Hill Road, Bandra West, Mumbai, 400050', 19.05960000, 72.83620000, 'CHAdeMO DC Fast', 180.00),
('VoltUp Station - Anna Nagar', '2nd Avenue, Anna Nagar, Chennai, 600040', 13.08460000, 80.20990000, 'CCS2 + Type 2 Combo', 130.00),
('ElectroCharge - Salt Lake', 'Sector V, Salt Lake City, Kolkata, 700091', 22.57260000, 88.43590000, 'Type 2 AC Charger', 110.00);

-- Slots for each station (for today, tomorrow, and day after)
-- Station 1 slots
INSERT INTO `slots` (`station_id`, `slot_date`, `start_time`, `end_time`, `status`) VALUES
(1, CURDATE(), '08:00:00', '09:00:00', 'available'),
(1, CURDATE(), '09:00:00', '10:00:00', 'available'),
(1, CURDATE(), '10:00:00', '11:00:00', 'booked'),
(1, CURDATE(), '11:00:00', '12:00:00', 'available'),
(1, CURDATE(), '12:00:00', '13:00:00', 'available'),
(1, CURDATE(), '13:00:00', '14:00:00', 'available'),
(1, CURDATE(), '14:00:00', '15:00:00', 'booked'),
(1, CURDATE(), '15:00:00', '16:00:00', 'available'),
(1, CURDATE(), '16:00:00', '17:00:00', 'available'),
(1, CURDATE(), '17:00:00', '18:00:00', 'available'),
(1, CURDATE() + INTERVAL 1 DAY, '08:00:00', '09:00:00', 'available'),
(1, CURDATE() + INTERVAL 1 DAY, '09:00:00', '10:00:00', 'available'),
(1, CURDATE() + INTERVAL 1 DAY, '10:00:00', '11:00:00', 'available'),
(1, CURDATE() + INTERVAL 1 DAY, '11:00:00', '12:00:00', 'available'),
(1, CURDATE() + INTERVAL 1 DAY, '12:00:00', '13:00:00', 'available'),

-- Station 2 slots
(2, CURDATE(), '08:00:00', '09:00:00', 'available'),
(2, CURDATE(), '09:00:00', '10:00:00', 'booked'),
(2, CURDATE(), '10:00:00', '11:00:00', 'available'),
(2, CURDATE(), '11:00:00', '12:00:00', 'available'),
(2, CURDATE(), '12:00:00', '13:00:00', 'available'),
(2, CURDATE(), '13:00:00', '14:00:00', 'available'),
(2, CURDATE(), '14:00:00', '15:00:00', 'available'),
(2, CURDATE(), '15:00:00', '16:00:00', 'booked'),
(2, CURDATE(), '16:00:00', '17:00:00', 'available'),
(2, CURDATE(), '17:00:00', '18:00:00', 'available'),
(2, CURDATE() + INTERVAL 1 DAY, '08:00:00', '09:00:00', 'available'),
(2, CURDATE() + INTERVAL 1 DAY, '09:00:00', '10:00:00', 'available'),
(2, CURDATE() + INTERVAL 1 DAY, '10:00:00', '11:00:00', 'available'),

-- Station 3 slots
(3, CURDATE(), '08:00:00', '09:00:00', 'booked'),
(3, CURDATE(), '09:00:00', '10:00:00', 'available'),
(3, CURDATE(), '10:00:00', '11:00:00', 'available'),
(3, CURDATE(), '11:00:00', '12:00:00', 'available'),
(3, CURDATE(), '12:00:00', '13:00:00', 'booked'),
(3, CURDATE(), '13:00:00', '14:00:00', 'available'),
(3, CURDATE(), '14:00:00', '15:00:00', 'available'),
(3, CURDATE(), '15:00:00', '16:00:00', 'available'),
(3, CURDATE(), '16:00:00', '17:00:00', 'available'),
(3, CURDATE(), '17:00:00', '18:00:00', 'available'),
(3, CURDATE() + INTERVAL 1 DAY, '08:00:00', '09:00:00', 'available'),
(3, CURDATE() + INTERVAL 1 DAY, '09:00:00', '10:00:00', 'available'),

-- Station 4 slots
(4, CURDATE(), '08:00:00', '09:00:00', 'available'),
(4, CURDATE(), '09:00:00', '10:00:00', 'available'),
(4, CURDATE(), '10:00:00', '11:00:00', 'available'),
(4, CURDATE(), '11:00:00', '12:00:00', 'booked'),
(4, CURDATE(), '12:00:00', '13:00:00', 'available'),
(4, CURDATE(), '13:00:00', '14:00:00', 'available'),
(4, CURDATE(), '14:00:00', '15:00:00', 'available'),
(4, CURDATE(), '15:00:00', '16:00:00', 'available'),
(4, CURDATE(), '16:00:00', '17:00:00', 'booked'),
(4, CURDATE(), '17:00:00', '18:00:00', 'available'),
(4, CURDATE() + INTERVAL 1 DAY, '08:00:00', '09:00:00', 'available'),
(4, CURDATE() + INTERVAL 1 DAY, '09:00:00', '10:00:00', 'available'),

-- Station 5 slots
(5, CURDATE(), '08:00:00', '09:00:00', 'available'),
(5, CURDATE(), '09:00:00', '10:00:00', 'available'),
(5, CURDATE(), '10:00:00', '11:00:00', 'booked'),
(5, CURDATE(), '11:00:00', '12:00:00', 'available'),
(5, CURDATE(), '12:00:00', '13:00:00', 'available'),
(5, CURDATE(), '13:00:00', '14:00:00', 'booked'),
(5, CURDATE(), '14:00:00', '15:00:00', 'available'),
(5, CURDATE(), '15:00:00', '16:00:00', 'available'),
(5, CURDATE(), '16:00:00', '17:00:00', 'available'),
(5, CURDATE(), '17:00:00', '18:00:00', 'available'),
(5, CURDATE() + INTERVAL 1 DAY, '08:00:00', '09:00:00', 'available'),
(5, CURDATE() + INTERVAL 1 DAY, '09:00:00', '10:00:00', 'available');

-- Sample bookings
INSERT INTO `bookings` (`user_id`, `station_id`, `slot_id`, `booking_date`, `start_time`, `end_time`, `total_cost`, `status`) VALUES
(1, 1, 3, CURDATE(), '10:00:00', '11:00:00', 150.00, 'confirmed'),
(2, 1, 7, CURDATE(), '14:00:00', '15:00:00', 150.00, 'confirmed'),
(1, 2, 17, CURDATE(), '09:00:00', '10:00:00', 120.00, 'confirmed'),
(3, 2, 24, CURDATE(), '15:00:00', '16:00:00', 120.00, 'confirmed'),
(2, 3, 29, CURDATE(), '08:00:00', '09:00:00', 180.00, 'confirmed'),
(3, 3, 33, CURDATE(), '12:00:00', '13:00:00', 180.00, 'confirmed'),
(1, 4, 48, CURDATE(), '11:00:00', '12:00:00', 130.00, 'confirmed'),
(2, 4, 53, CURDATE(), '16:00:00', '17:00:00', 130.00, 'confirmed'),
(3, 5, 57, CURDATE(), '10:00:00', '11:00:00', 110.00, 'confirmed'),
(1, 5, 60, CURDATE(), '13:00:00', '14:00:00', 110.00, 'confirmed');
