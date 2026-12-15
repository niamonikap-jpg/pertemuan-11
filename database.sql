CREATE DATABASE IF NOT EXISTS sekolah
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sekolah;

CREATE TABLE IF NOT EXISTS siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(10) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    nilai INT NOT NULL
);

INSERT INTO siswa (nis, nama, nilai) VALUES
('001', 'Andi Pratama', 85),
('002', 'Budi Santoso', 90),
('003', 'Citra Lestari', 88)
ON DUPLICATE KEY UPDATE
    nama = VALUES(nama),
    nilai = VALUES(nilai);
