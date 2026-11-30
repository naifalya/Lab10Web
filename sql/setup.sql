CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4;
USE latihan_oop;

-- Latihan 3: tabel users (sesuai modul)
CREATE TABLE IF NOT EXISTS users (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    nama  VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE
);

-- Modul artikel (Latihan Pengayaan B dan C)
CREATE TABLE IF NOT EXISTS artikel (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    judul      VARCHAR(200) NOT NULL,
    kategori   VARCHAR(50)  NOT NULL,
    status     VARCHAR(10)  NOT NULL DEFAULT 'draft',
    tag        VARCHAR(100) NOT NULL DEFAULT '',
    isi        TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Jika tabel artikel sudah dibuat lebih dulu tanpa kolom status dan tag, dua baris ini menambahkannya
-- (sintaks IF NOT EXISTS berlaku di MariaDB bawaan XAMPP).
ALTER TABLE artikel ADD COLUMN IF NOT EXISTS status VARCHAR(10) NOT NULL DEFAULT 'draft';
ALTER TABLE artikel ADD COLUMN IF NOT EXISTS tag VARCHAR(100) NOT NULL DEFAULT '';

-- Modul kategori (Latihan Pengayaan D)
CREATE TABLE IF NOT EXISTS kategori (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nama       VARCHAR(50) NOT NULL UNIQUE,
    keterangan VARCHAR(200)
);
INSERT IGNORE INTO kategori (nama, keterangan) VALUES
    ('Komputer', 'Laptop, PC, dan aksesorisnya'),
    ('Elektronik', 'Perangkat elektronik umum'),
    ('Hand Phone', 'Ponsel dan aksesorisnya');

-- Modul barang: CRUD dari Praktikum 8 dan 9
CREATE TABLE IF NOT EXISTS data_barang (
    id_barang  INT AUTO_INCREMENT PRIMARY KEY,
    kategori   VARCHAR(30),
    nama       VARCHAR(100) NOT NULL,
    gambar     VARCHAR(100),
    harga_beli DECIMAL(10,0),
    harga_jual DECIMAL(10,0),
    stok       INT
);

