-- Setup Database untuk RT/RW Management
-- Jalankan di MySQL/HeidiSQL

-- Buat database jika belum ada
CREATE DATABASE IF NOT EXISTS rt_rw_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Gunakan database
USE rt_rw_management;

-- Tampilkan pesan
SELECT 'Database rt_rw_management berhasil dibuat!' AS Status;
