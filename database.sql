CREATE DATABASE IF NOT EXISTS tabungan_db;
USE tabungan_db;

-- Tabel untuk menyimpan data user (Admin dan Siswa)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(50) NOT NULL,
    role ENUM('admin', 'siswa') NOT NULL,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(10) NOT NULL
);

-- Tabel untuk menyimpan riwayat tabungan
CREATE TABLE IF NOT EXISTS tabungan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    tanggal DATE NOT NULL,
    jenis ENUM('masuk', 'keluar') NOT NULL,
    nominal INT NOT NULL,
    kelas VARCHAR(10) NOT NULL
);

-- Insert data awal (1 Admin dan 3 Siswa sebagai contoh)
INSERT INTO users (username, password, role, nama, kelas) VALUES
('admin', 'admin123', 'admin', 'Administrator', 'admin'),
('siswa10', 'siswa123', 'siswa', 'Budi Santoso', '10'),
('siswa11', 'siswa123', 'siswa', 'Siti Rahma', '11'),
('siswa12', 'siswa123', 'siswa', 'Andi Wijaya', '12');