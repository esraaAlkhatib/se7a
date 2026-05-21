-- Sehha Plus — run this once in phpMyAdmin or via MySQL CLI
-- mysql -u root -p < setup_db.sql

CREATE DATABASE IF NOT EXISTS sehha_plus
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE sehha_plus;

CREATE TABLE IF NOT EXISTS users (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100)  NOT NULL,
  email         VARCHAR(150)  UNIQUE NOT NULL,
  password_hash VARCHAR(255)  NOT NULL,
  role          ENUM('patient','doctor','manager') NOT NULL,
  created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS doctors (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT UNIQUE NOT NULL,
  specialty  VARCHAR(100),
  clinic     VARCHAR(100),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS patients (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  user_id        INT UNIQUE NOT NULL,
  phone          VARCHAR(30),
  loyalty_points INT DEFAULT 0,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
