<?php

// Praktikum 13: detail error hanya masuk log, tidak tampil ke pengguna.
ini_set('display_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

ob_start();
session_start();

require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Auth.php';
require_once __DIR__ . '/helpers/functions.php';

// Satu objek Database dipakai bersama oleh semua modul.
try {
    $db = new Database();
} catch (RuntimeException $e) {
    http_response_code(500);
    exit('Terjadi kesalahan pada koneksi database.');
}

$routes = [
    'artikel/index'  => ['file' => __DIR__ . '/module/artikel/index.php',  'title' => 'Daftar Artikel'],
    'artikel/tambah' => ['file' => __DIR__ . '/module/artikel/tambah.php', 'title' => 'Tambah Artikel'],
    'artikel/ubah'   => ['file' => __DIR__ . '/module/artikel/ubah.php',   'title' => 'Ubah Artikel'],
    'artikel/hapus'  => ['file' => __DIR__ . '/module/artikel/hapus.php',  'title' => 'Hapus Artikel'],
    // Praktikum 12
    'artikel/api-demo' => ['file' => __DIR__ . '/module/artikel/api-demo.php', 'title' => 'Demo API Artikel'],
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
    // Praktikum 11
    'auth/register'   => ['file' => __DIR__ . '/module/auth/register.php',   'title' => 'Registrasi'],
    'auth/login'      => ['file' => __DIR__ . '/module/auth/login.php',      'title' => 'Login'],
    'auth/logout'     => ['file' => __DIR__ . '/module/auth/logout.php',     'title' => 'Logout'],
    'dashboard/index' => ['file' => __DIR__ . '/module/dashboard/index.php', 'title' => 'Dashboard'],
    'profil/index'    => ['file' => __DIR__ . '/module/profil/index.php',    'title' => 'Profil'],
    'admin/kelola'    => ['file' => __DIR__ . '/module/admin/kelola.php',    'title' => 'Kelola (Admin)'],
];

$protectedRoutes = [
    'dashboard/index', 'profil/index',
    'artikel/tambah', 'artikel/ubah',
    'barang/tambah', 'barang/ubah',
    'kategori/tambah', 'kategori/ubah',
];

$adminRoutes = [
    'admin/kelola',
    'user/index', 'user/tambah', 'user/hapus',
    // Praktikum 13: hapus data hanya untuk admin
    'artikel/hapus', 'barang/hapus',
];

$path     = $_SERVER['PATH_INFO'] ?? '/artikel/index';
$segments = array_values(array_filter(explode('/', trim($path, '/')), 'strlen'));
$module   = $segments[0] ?? 'artikel';
$page     = $segments[1] ?? 'index';
$routeKey = $module . '/' . $page;

if (count($segments) <= 2 && array_key_exists($routeKey, $routes)) {
    $current = $routeKey;
    $title   = $routes[$routeKey]['title'];
    $content = $routes[$routeKey]['file'];

    if (in_array($routeKey, $adminRoutes, true)) {
        Auth::requireRole('admin');
    } elseif (in_array($routeKey, $protectedRoutes, true)) {
        Auth::requireLogin();
    }

    // Yang sudah login tidak perlu membuka halaman login/registrasi lagi.
    if (Auth::check() && in_array($routeKey, ['auth/login', 'auth/register'], true)) {
        redirect('dashboard/index');
    }
} else {
    http_response_code(404);
    $current = '404';
    $title   = '404 - Tidak ditemukan';
    $content = null;
}

include __DIR__ . '/template/header.php';
if ($content !== null) {
    try {
        require $content;
    } catch (Throwable $e) {
        error_log($e->getMessage());
        http_response_code(500);
        echo '<div class="alert alert-gagal">Terjadi kesalahan pada server. Silakan coba lagi.</div>';
    }
} else {
    echo '<section><h2>404 - Modul atau halaman tidak ditemukan</h2>'
       . '<p>Route <code>' . e($routeKey) . '</code> tidak terdaftar.</p>'
       . '<a href="' . e(url('artikel/index')) . '">Kembali ke daftar artikel</a></section>';
}
include __DIR__ . '/template/footer.php';
