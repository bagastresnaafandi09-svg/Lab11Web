-- Jalankan di phpMyAdmin pada database Praktikum 10 yang sudah digunakan.
-- Jika tabel users belum memiliki data dan belum memiliki kolom ini:
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL,
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';

-- Pastikan email memiliki UNIQUE INDEX.
-- Periksa dahulu apakah indeks unik email sudah ada sebelum menjalankan:
-- ALTER TABLE users ADD UNIQUE (email);

-- Jika tabel users sudah berisi data:
-- 1. Tambahkan password_hash sebagai nullable terlebih dahulu:
-- ALTER TABLE users ADD COLUMN password_hash VARCHAR(255) NULL;
-- 2. Isi hash setiap akun lama melalui proses PHP password_hash().
-- 3. Setelah semua terisi, ubah menjadi NOT NULL:
-- ALTER TABLE users MODIFY password_hash VARCHAR(255) NOT NULL;
-- Jangan isi password_hash dengan password teks biasa.
