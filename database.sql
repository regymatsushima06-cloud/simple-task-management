-- Membuat Database
CREATE DATABASE IF NOT EXISTS task_management;

-- Menggunakan Database
USE task_management;

-- Membuat Tabel Tasks
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    status ENUM('Belum Selesai','Selesai') DEFAULT 'Belum Selesai',
    tanggal DATE NOT NULL
);