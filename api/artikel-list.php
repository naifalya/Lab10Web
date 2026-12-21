<?php
// api/artikel-list.php (Praktikum 13): GET ?q=kata&page=1
// Publik: tamu hanya melihat artikel terbit, pengguna login melihat semua.
ini_set('display_errors', '0');
session_start();

require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    echo json_encode(['success' => false, 'message' => 'Method tidak diizinkan.']);
    exit;
}

$hanyaTerbit = !Auth::check();
session_write_close();

try {
    $q = $_GET['q'] ?? '';
    $q = is_string($q) ? mb_substr(trim($q), 0, 100) : '';

    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
    $page = ($page && $page > 0) ? $page : 1;
    $perPage = 10;

    $db = new Database();
    $total = $db->countArtikel($q, $hanyaTerbit);
    $totalPages = (int) ceil($total / $perPage);
    $page = min($page, max(1, $totalPages)); // halaman di luar rentang -> halaman terakhir

    echo json_encode([
        'success' => true,
        'data' => $db->getArtikelPage($q, $hanyaTerbit, $perPage, ($page - 1) * $perPage),
        'pagination' => [
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages,
        ],
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan saat mengambil data.']);
}
