-- ============================================
-- Database Admin Kopi Senja
-- Import lewat phpMyAdmin atau: mysql -u root < database.sql
-- ============================================

CREATE DATABASE IF NOT EXISTS db_cafe CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_cafe;

DROP TABLE IF EXISTS menu;
DROP TABLE IF EXISTS kategori;

CREATE TABLE kategori (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE menu (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT NOT NULL,
    kode        VARCHAR(10)  NOT NULL UNIQUE,
    nama        VARCHAR(100) NOT NULL,
    harga       INT          NOT NULL DEFAULT 0,
    stok        INT          NOT NULL DEFAULT 0,
    deskripsi   TEXT,
    status      ENUM('tersedia','habis') NOT NULL DEFAULT 'tersedia',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_menu_kategori FOREIGN KEY (kategori_id) REFERENCES kategori(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO kategori (nama) VALUES
('Kopi'), ('Non-Kopi'), ('Kue & Pastry'), ('Makanan');

INSERT INTO menu (kategori_id, kode, nama, harga, stok, deskripsi, status) VALUES
(1, 'KP001', 'Cappuccino',          28000, 50, 'Espresso, susu steamed, dan foam lembut.', 'tersedia'),
(1, 'KP002', 'Es Kopi Susu Senja',  24000, 80, 'Kopi susu gula aren khas Kopi Senja.',      'tersedia'),
(1, 'KP003', 'Americano',           22000, 40, 'Espresso dengan air panas, rasa bold.',     'tersedia'),
(2, 'NK001', 'Matcha Latte',        30000, 25, 'Matcha Jepang premium dengan susu segar.',  'tersedia'),
(2, 'NK002', 'Chocolate Hazelnut',  27000,  0, 'Cokelat pekat dengan sirup hazelnut.',      'habis'),
(3, 'KU001', 'Butter Croissant',    22000, 15, 'Renyah di luar, lembut di dalam.',          'tersedia'),
(4, 'MK001', 'Nasi Goreng Kampung', 35000, 20, 'Nasi goreng dengan telur dan ayam suwir.',  'tersedia');
