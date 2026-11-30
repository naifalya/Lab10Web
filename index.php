<?php
// index.php: Front Controller dan Router.
// Semua request masuk lewat file ini (lihat .htaccess).
// ob_start() menahan output supaya header() untuk redirect di modul tetap bisa dipakai
// walaupun template/header.php sudah dimuat lebih dulu.
ob_start();
session_start();

require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/helpers/functions.php';

// Satu objek Database dipakai bersama oleh semua modul.
try {
    $db = new Database();
} catch (RuntimeException $e) {
    http_response_code(500);
    exit('Terjadi kesalahan pada koneksi database.');
}

// Whitelist route: hanya route di daftar ini yang boleh dimuat.
$routes = [
    'artikel/index'  => ['file' => __DIR__ . '/module/artikel/index.php',  'title' => 'Daftar Artikel'],
    'artikel/tambah' => ['file' => __DIR__ . '/module/artikel/tambah.php', 'title' => 'Tambah Artikel'],
    'artikel/ubah'   => ['file' => __DIR__ . '/module/artikel/ubah.php',   'title' => 'Ubah Artikel'],
    'artikel/hapus'  => ['file' => __DIR__ . '/module/artikel/hapus.php',  'title' => 'Hapus Artikel'],
    'barang/index'  => ['file' => __DIR__ . '/module/barang/index.php',  'title' => 'Data Barang'],
    'barang/tambah' => ['file' => __DIR__ . '/module/barang/tambah.php', 'title' => 'Tambah Barang'],
    'barang/ubah'   => ['file' => __DIR__ . '/module/barang/ubah.php',   'title' => 'Ubah Barang'],
    'barang/hapus'  => ['file' => __DIR__ . '/module/barang/hapus.php',  'title' => 'Hapus Barang'],
    'kategori/index'  => ['file' => __DIR__ . '/module/kategori/index.php',  'title' => 'Data Kategori'],
    'kategori/tambah' => ['file' => __DIR__ . '/module/kategori/tambah.php', 'title' => 'Tambah Kategori'],
    'kategori/ubah'   => ['file' => __DIR__ . '/module/kategori/ubah.php',   'title' => 'Ubah Kategori'],
    'user/index'    => ['file' => __DIR__ . '/module/user/index.php',    'title' => 'Data User'],
    'user/tambah'   => ['file' => __DIR__ . '/module/user/tambah.php',   'title' => 'Tambah User'],
    'user/hapus'    => ['file' => __DIR__ . '/module/user/hapus.php',    'title' => 'Hapus User'],
];

// Path dibaca dari PATH_INFO (hasil rewrite). Bawaan: artikel/index (sama seperti modul).
$path     = $_SERVER['PATH_INFO'] ?? '/artikel/index';
$segments = array_values(array_filter(explode('/', trim($path, '/')), 'strlen'));
$module   = $segments[0] ?? 'artikel';
$page     = $segments[1] ?? 'index';
$routeKey = $module . '/' . $page;

if (count($segments) <= 2 && array_key_exists($routeKey, $routes)) {
    $current = $routeKey;
    $title   = $routes[$routeKey]['title'];
    $content = $routes[$routeKey]['file'];
} else {
    http_response_code(404);
    $current = '404';
    $title   = '404 - Tidak ditemukan';
    $content = null;
}

include __DIR__ . '/template/header.php';
if ($content !== null) {
    require $content;
} else {
    echo '<section><h2>404 - Modul atau halaman tidak ditemukan</h2>'
       . '<p>Route <code>' . e($routeKey) . '</code> tidak terdaftar.</p>'
       . '<a href="' . e(url('artikel/index')) . '">Kembali ke daftar artikel</a></section>';
}
include __DIR__ . '/template/footer.php';
