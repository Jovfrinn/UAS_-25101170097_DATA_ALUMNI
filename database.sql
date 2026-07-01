-- Database: db_alumni
CREATE DATABASE IF NOT EXISTS db_alumni CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_alumni;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user',
    created_at DATETIME NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS alumni (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(30) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    jurusan VARCHAR(100) NOT NULL,
    angkatan VARCHAR(10) NOT NULL,
    tahun_lulus VARCHAR(10) NOT NULL,
    no_hp VARCHAR(20) DEFAULT NULL,
    email VARCHAR(100) DEFAULT NULL,
    alamat TEXT DEFAULT NULL,
    pekerjaan VARCHAR(100) DEFAULT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    status ENUM('bekerja', 'tidak bekerja') NOT NULL DEFAULT 'bekerja',
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_search (nama, jurusan, angkatan)
) ENGINE=InnoDB;

-- Akun admin default: username "admin" password "admin123"
-- Hash di bawah dibuat dengan password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO users (username, password, name, role, created_at) VALUES
('admin', '$2y$10$ut6dNH9NhqD.W09MQy3HgOknoFYPprcD9eR.EbeyFLH3f3iRJxFvG', 'Administrator', 'admin', NOW());

-- Contoh data alumni
INSERT INTO alumni (nim, nama, jurusan, angkatan, tahun_lulus, no_hp, email, alamat, pekerjaan, status, created_at, updated_at) VALUES
('251011700970', 'Jovfrin', 'Sistem Informasi', '2025', '2029', '081211963047', 'jovfrin@mail.com', 'Depok', 'Full Stack Developer', 'bekerja', NOW(), NOW()),
('2021110001', 'Ahmad Fauzi', 'Sistem Informasi', '2021', '2025', '081234567890', 'ahmad.fauzi@mail.com', 'Jakarta Selatan', 'Software Engineer', 'bekerja', NOW(), NOW()),
('2021110002', 'Siti Nurhaliza', 'Sistem Informasi', '2021', '2025', '081234567891', 'siti.n@mail.com', 'Tangerang Selatan', NULL, 'tidak bekerja', NOW(), NOW()),
('2020110015', 'Budi Santoso', 'Teknik Informatika', '2020', '2024', '081234567892', 'budi.s@mail.com', 'Depok', 'Backend Developer', 'bekerja', NOW(), NOW()),
('2020110016', 'Dewi Lestari', 'Teknik Informatika', '2020', '2024', '081234567893', 'dewi.l@mail.com', 'Bogor', NULL, 'tidak bekerja', NOW(), NOW()),
('2021110003', 'Rian Hidayat', 'Sistem Informasi', '2021', '2025', '081234567894', 'rian.h@mail.com', 'Jakarta Barat', 'System Analyst', 'bekerja', NOW(), NOW()),
('2021110004', 'Larasati Putri', 'Sistem Informasi', '2021', '2025', '081234567895', 'laras.p@mail.com', 'Tangerang', NULL, 'tidak bekerja', NOW(), NOW()),
('2020110017', 'Hendra Wijaya', 'Teknik Informatika', '2020', '2024', '081234567896', 'hendra.w@mail.com', 'Bekasi', 'Android Developer', 'bekerja', NOW(), NOW()),
('2020110018', 'Fitriani', 'Teknik Informatika', '2020', '2024', '081234567897', 'fitri@mail.com', 'Jakarta Timur', 'QA Engineer', 'bekerja', NOW(), NOW()),
('2019110050', 'Aditya Pratama', 'Sistem Informasi', '2019', '2023', '081234567898', 'adit.p@mail.com', 'Jakarta Utara', 'Product Manager', 'bekerja', NOW(), NOW()),
('2019110051', 'Nadia Utami', 'Sistem Informasi', '2019', '2023', '081234567899', 'nadia.u@mail.com', 'Depok', NULL, 'tidak bekerja', NOW(), NOW()),
('2022110005', 'Reza Pahlevi', 'Teknik Informatika', '2022', '2026', '081234567800', 'reza.p@mail.com', 'Tangerang Selatan', 'Frontend Engineer', 'bekerja', NOW(), NOW()),
('2022110006', 'Dina Mariana', 'Teknik Informatika', '2022', '2026', '081234567801', 'dina.m@mail.com', 'Bogor', NULL, 'tidak bekerja', NOW(), NOW()),
('2023110001', 'Rian Gunawan', 'Sistem Informasi', '2023', '2027', '081234567802', 'rian.g@mail.com', 'Jakarta Pusat', 'Database Administrator', 'bekerja', NOW(), NOW()),
('2023110002', 'Sari Indah', 'Sistem Informasi', '2023', '2027', '081234567803', 'sari.i@mail.com', 'Bekasi', NULL, 'tidak bekerja', NOW(), NOW());
