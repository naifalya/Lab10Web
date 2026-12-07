-- Praktikum 11: jalankan di phpMyAdmin (database latihan_oop)
ALTER TABLE users
    ADD COLUMN password_hash VARCHAR(255) NOT NULL DEFAULT '',
    ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'user';


