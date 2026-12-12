-- DATABASE NURFIF.W.O - Wedding Organizer
CREATE DATABASE IF NOT EXISTS nurfif_wo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nurfif_wo;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS payments, event_tasks, booking_vendor, bookings, vendors, wedding_packages, couples, users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(255) NOT NULL,
 email VARCHAR(255) NOT NULL UNIQUE,
 email_verified_at TIMESTAMP NULL,
 password VARCHAR(255) NOT NULL,
 role ENUM('Admin','User') NOT NULL DEFAULT 'User',
 remember_token VARCHAR(100) NULL,
 created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE couples (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 bride_name VARCHAR(150) NOT NULL, groom_name VARCHAR(150) NOT NULL,
 phone VARCHAR(30) NOT NULL, email VARCHAR(255) NULL,
 created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE wedding_packages (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL, category VARCHAR(100) NOT NULL,
 description TEXT NULL, price DECIMAL(14,2) NOT NULL,
 capacity INT UNSIGNED NOT NULL DEFAULT 100,
 created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE vendors (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL, category VARCHAR(100) NOT NULL,
 phone VARCHAR(30) NULL, email VARCHAR(255) NULL,
 price_range VARCHAR(150) NULL, description TEXT NULL,
 created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE bookings (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 couple_id BIGINT UNSIGNED NOT NULL,
 wedding_package_id BIGINT UNSIGNED NOT NULL,
 event_date DATE NOT NULL, venue VARCHAR(255) NOT NULL,
 guest_count INT UNSIGNED NOT NULL DEFAULT 0,
 total_price DECIMAL(14,2) NOT NULL, deposit DECIMAL(14,2) NOT NULL DEFAULT 0,
 status ENUM('Menunggu','Dikonfirmasi','Berjalan','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu',
 notes TEXT NULL, created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
 CONSTRAINT fk_bookings_couple FOREIGN KEY (couple_id) REFERENCES couples(id) ON UPDATE CASCADE ON DELETE CASCADE,
 CONSTRAINT fk_bookings_package FOREIGN KEY (wedding_package_id) REFERENCES wedding_packages(id) ON UPDATE CASCADE ON DELETE RESTRICT,
 INDEX idx_bookings_event_date (event_date), INDEX idx_bookings_status (status)
) ENGINE=InnoDB;

CREATE TABLE booking_vendor (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 booking_id BIGINT UNSIGNED NOT NULL, vendor_id BIGINT UNSIGNED NOT NULL,
 created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
 CONSTRAINT fk_bv_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON UPDATE CASCADE ON DELETE CASCADE,
 CONSTRAINT fk_bv_vendor FOREIGN KEY (vendor_id) REFERENCES vendors(id) ON UPDATE CASCADE ON DELETE CASCADE,
 UNIQUE KEY uq_booking_vendor (booking_id, vendor_id)
) ENGINE=InnoDB;

CREATE TABLE event_tasks (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 booking_id BIGINT UNSIGNED NOT NULL, title VARCHAR(255) NOT NULL,
 due_date DATE NULL, is_completed BOOLEAN NOT NULL DEFAULT FALSE, notes TEXT NULL,
 created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
 CONSTRAINT fk_tasks_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON UPDATE CASCADE ON DELETE CASCADE,
 INDEX idx_tasks_completed (is_completed)
) ENGINE=InnoDB;

CREATE TABLE payments (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 booking_id BIGINT UNSIGNED NOT NULL, amount DECIMAL(14,2) NOT NULL,
 payment_date DATE NOT NULL, method VARCHAR(80) NOT NULL,
 status ENUM('Menunggu','Terverifikasi','Ditolak') NOT NULL DEFAULT 'Menunggu',
 reference VARCHAR(150) NULL, created_at TIMESTAMP NULL, updated_at TIMESTAMP NULL,
 CONSTRAINT fk_payments_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON UPDATE CASCADE ON DELETE CASCADE,
 INDEX idx_payments_status (status), INDEX idx_payments_date (payment_date)
) ENGINE=InnoDB;

INSERT INTO wedding_packages (name,category,description,price,capacity,created_at,updated_at) VALUES
('Intimate Garden','Intimate','Paket intimate dengan suasana garden.',35000000,100,NOW(),NOW()),
('Grand Ballroom','Grand','Paket resepsi ballroom elegan.',95000000,500,NOW(),NOW()),
('Classic Wedding','Classic','Paket pernikahan klasik dan elegan.',55000000,250,NOW(),NOW());

INSERT INTO vendors (name,category,phone,email,price_range,description,created_at,updated_at) VALUES
('Bloom Decoration','Dekorasi','081234567890','bloom@example.test','Mulai Rp 5.000.000','Vendor dekorasi rekanan.',NOW(),NOW()),
('Melody Wedding Music','Musik','081234567891','melody@example.test','Mulai Rp 3.000.000','Vendor musik rekanan.',NOW(),NOW()),
('Golden Frame Photography','Fotografi','081234567892','photo@example.test','Mulai Rp 4.000.000','Vendor dokumentasi.',NOW(),NOW());

INSERT INTO couples (bride_name,groom_name,phone,email,created_at,updated_at) VALUES
('Alya','Raka','081234567890','alya@example.test',NOW(),NOW());

-- Buat akun Admin melalui Laravel seeder agar password di-hash dengan aman.
