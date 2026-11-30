<?php
// config.php
// Konfigurasi koneksi database (sesuai modul: database latihan_oop).
// Dipisahkan dari class Database agar mudah diganti tanpa mengubah kode class.
// Jangan mengunggah kredensial database produksi ke repository publik.
return [
    'host'     => getenv('DB_HOST') ?: 'localhost',
    'username' => getenv('DB_USER') ?: 'root',
    'password' => getenv('DB_PASS') ?: '',
    'db_name'  => getenv('DB_NAME') ?: 'latihan_oop',
];
