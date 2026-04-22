CREATE DATABASE IF NOT EXISTS boat_restaurant
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE boat_restaurant;

CREATE TABLE IF NOT EXISTS contacts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  request_id VARCHAR(32) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(40) NULL,
  message TEXT NOT NULL,
  submitted_at DATETIME NOT NULL,
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_contacts_email (email),
  INDEX idx_contacts_submitted_at (submitted_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reservations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  request_id VARCHAR(32) NOT NULL UNIQUE,
  name VARCHAR(120) NOT NULL,
  phone VARCHAR(40) NOT NULL,
  guests_label VARCHAR(30) NOT NULL,
  guests_count TINYINT UNSIGNED NULL,
  reservation_date DATE NOT NULL,
  reservation_time VARCHAR(20) NOT NULL,
  message TEXT NULL,
  submitted_at DATETIME NOT NULL,
  ip_address VARCHAR(45) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_reservations_date (reservation_date),
  INDEX idx_reservations_phone (phone),
  INDEX idx_reservations_submitted_at (submitted_at)
) ENGINE=InnoDB;
