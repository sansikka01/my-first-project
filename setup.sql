-- ============================================
-- Natural Flowers & Photo Frames - DB Setup
-- Run this in phpMyAdmin or MySQL terminal
-- ============================================

CREATE DATABASE IF NOT EXISTS natural_flower;
USE natural_flower;

-- ── Users table (login/register) ──
CREATE TABLE IF NOT EXISTS users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email    VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role     ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ── Default admin account ──
-- Username: admin  |  Password: admin123
INSERT INTO users (username, email, password, role) VALUES (
    'admin',
    'admin@naturalflowers.in',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'admin'
) ON DUPLICATE KEY UPDATE username = username;

-- ── Flowers table ──
CREATE TABLE IF NOT EXISTS flowers (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(200) NOT NULL
);

-- ── Sample flowers ──
INSERT INTO flowers (name, price, image) VALUES
('Red Rose Bouquet',     899,  'rose.jpg'),
('Pink Lily Bouquet',    999,  'pinklily.jpg'),
('Sunflower Bouquet',    799,  'sunflower.jpg'),
('White Lily Bouquet',   999,  'lily.jpg'),
('Mixed Rose Bouquet',   1199, 'mixeds.jpg'),
('Carnation Basket',     749,  'carnation.jpg'),
('Lotus Bouquet',        849,  'lotus.jpg'),
('Gerbera Bouquet',      899,  'gerbera.jpg'),
('Jasmine Bouquet',      500,  'jasmine.jpg'),
('White Rose Bouquet',   850,  'whiterose.jpg'),
('Hot Pink Rose Bouquet',800,  'pinkrose.jpg'),
('Anthurium Bouquet',    900,  'anthurium.jpg')
;

-- ── Frames table ──
CREATE TABLE IF NOT EXISTS frames (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(200) NOT NULL
);

-- ── Sample frames ──
INSERT INTO frames (name, price, image) VALUES
('Leopard Frame',   2199, 'leopard.jpg'),
('Elephant Frame',  2499, 'elephant.jpg'),
('Lion Frame',      2299, 'lion.jpg'),
('Waterfall Frame', 1999, 'waterfall.jpg'),
('Zebra Frame',     1599, 'zebra.jpg'),
('Parrot Frame',    1599, 'parrot.jpg'),
('Peacock Frame',   1599, 'peacock.jpg')
;

-- ── Customer / Orders table ──
CREATE TABLE IF NOT EXISTS customer (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    name    VARCHAR(150) NOT NULL,
    phone   VARCHAR(20)  NOT NULL,
    email   VARCHAR(150) NOT NULL,
    address TEXT         NOT NULL,
    city    VARCHAR(100) NOT NULL,
    payment VARCHAR(50)  NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ── Contact messages table ──
CREATE TABLE IF NOT EXISTS contact_messages (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    name    VARCHAR(150) NOT NULL,
    email   VARCHAR(150) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT         NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
