<?php
// api/artikel.php: REST API sederhana untuk resource artikel (Praktikum 12).
//
//   GET    /api/artikel.php          -> daftar artikel          (publik)
//   GET    /api/artikel.php?id=5     -> satu artikel            (publik)
//   POST   /api/artikel.php          -> tambah artikel          (login + CSRF)
//   PUT    /api/artikel.php?id=5     -> ganti seluruh artikel   (login + CSRF)
//   PATCH  /api/artikel.php?id=5     -> ubah sebagian artikel   (login + CSRF)
//   DELETE /api/artikel.php?id=5     -> hapus artikel           (login + CSRF)
//
// Semua respons berupa JSON murni. Detail error database hanya ditulis ke error log.

// Notice/warning PHP tidak boleh bocor ke body dan merusak JSON.
ini_set('display_errors', '0');

session_start();

require_once __DIR__ . '/../class/Database.php';
require_once __DIR__ . '/../class/Auth.php';
require_once __DIR__ . '/../helpers/functions.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

/* ---------- Fungsi bantu ---------- */

// Mengirim respons JSON lalu menghentikan skrip.
function kirimJson(int $status, array $isi): void
{
    http_response_code($status);
    echo json_encode($isi, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function kirimError(int $status, string $pesan, array $errors = []): void
{
    $isi = ['success' => false, 'message' => $pesan];
    if ($errors) {
        $isi['errors'] = $errors;
    }
    kirimJson($status, $isi);
}

// Kolom tag di database berupa teks "PHP,OOP"; di API dijadikan array.
function formatArtikel(array $row): array
{
    return [
        'id'         => (int) $row['id'],
        'judul'      => $row['judul'],
        'kategori'   => $row['kategori'],
        'status'     => $row['status'],
        'tag'        => $row['tag'] === '' ? [] : explode(',', $row['tag']),
        'isi'        => $row['isi'],
        'created_at' => $row['created_at'] ?? null,
    ];
}

// ID dari query string. Hasil: int > 0, atau null jika tidak ada/tidak valid.
function ambilId(): ?int
{
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    return ($id !== false && $id !== null && $id > 0) ? $id : null;
}

// Membaca body JSON. Body kosong atau bukan objek JSON dianggap 400.
function bacaBodyJson(): array
{
    $mentah = file_get_contents('php://input');
    $data   = json_decode($mentah, true);
    if (!is_array($data) || json_last_error() !== JSON_ERROR_NONE) {
        kirimError(400, 'Body harus berupa JSON yang valid.');
    }
    return $data;
}

// Endpoint tulis: wajib login (401) dan token CSRF valid (403).
function wajibLoginDanCsrf(): void
{
    if (!Auth::check()) {
        kirimError(401, 'Silakan login terlebih dahulu.');
    }
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $token)) {
        kirimError(403, 'Token CSRF tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

// Menyusun input artikel dari array JSON, nilai yang tidak dikirim diisi $dasar.
function susunInput(array $json, array $dasar): array
{
    $in = $dasar;
    foreach (['judul', 'kategori', 'status', 'isi'] as $k) {
        if (array_key_exists($k, $json)) {
            // Nilai non-string dijadikan string kosong agar ditolak validasi.
            $in[$k] = is_string($json[$k]) ? trim($json[$k]) : '';
        }
    }
    if (array_key_exists('tag', $json)) {
        $in['tag'] = is_array($json['tag']) ? array_values(array_filter($json['tag'], 'is_string')) : ['?'];
    }
    return $in;
}

/* ---------- Routing berdasarkan HTTP method ---------- */

$method    = $_SERVER['REQUEST_METHOD'];
$diizinkan = ['GET', 'POST', 'PUT', 'PATCH', 'DELETE'];

if (!in_array($method, $diizinkan, true)) {
    header('Allow: ' . implode(', ', $diizinkan));
    kirimError(405, 'Method tidak diizinkan.');
}

try {
    $db = new Database();

    /* ----- GET: baca data ----- */
    if ($method === 'GET') {
        if (isset($_GET['id'])) {
            $id = ambilId();
            if ($id === null) {
                kirimError(400, 'ID tidak valid.');
            }
            $row = $db->getArtikel($id);
            if ($row === null || (!Auth::check() && $row['status'] !== 'terbit')) {
                kirimError(404, 'Artikel tidak ditemukan.');
            }
            kirimJson(200, ['success' => true, 'data' => formatArtikel($row)]);
        }

        $rows = $db->getAllArtikel();
        if (!Auth::check()) {
            // Tamu hanya boleh melihat artikel yang sudah terbit.
            $rows = array_values(array_filter($rows, fn($r) => $r['status'] === 'terbit'));
        }
        $data = array_map('formatArtikel', $rows);
        kirimJson(200, ['success' => true, 'count' => count($data), 'data' => $data]);
    }

    /* ----- POST: tambah data ----- */
    if ($method === 'POST') {
        wajibLoginDanCsrf();
        $in  = susunInput(bacaBodyJson(), [
            'judul' => '', 'kategori' => 'Berita', 'status' => 'draft', 'tag' => [], 'isi' => '',
        ]);
        $err = validasiArtikel($in);
        if ($err) {
            kirimError(400, 'Data tidak valid.', $err);
        }
        if (!$db->insertArtikel($in['judul'], $in['kategori'], $in['status'], implode(',', $in['tag']), $in['isi'])) {
            kirimError(500, 'Gagal menyimpan artikel.');
        }
        kirimJson(201, [
            'success' => true,
            'message' => 'Artikel berhasil ditambahkan.',
            'id'      => $db->insertId(),
        ]);
    }

    /* ----- PUT, PATCH, DELETE: butuh ?id= ----- */
    wajibLoginDanCsrf();

    $id = ambilId();
    if ($id === null) {
        kirimError(400, 'ID tidak valid.');
    }
    $lama = $db->getArtikel($id);
    if ($lama === null) {
        kirimError(404, 'Artikel tidak ditemukan.');
    }

    if ($method === 'DELETE') {
        if (!Auth::isAdmin()) {
            kirimError(403, 'Hanya admin yang dapat menghapus artikel.');
        }
        if (!$db->deleteArtikel($id)) {
            kirimError(500, 'Gagal menghapus artikel.');
        }
        kirimJson(200, ['success' => true, 'message' => 'Artikel berhasil dihapus.']);
    }

    // PUT mengganti seluruh resource (judul dan isi wajib, sisanya memakai nilai bawaan).
    // PATCH hanya mengubah field yang dikirim; field lain tetap seperti semula.
    $json = bacaBodyJson();
    if ($method === 'PUT') {
        $dasar = ['judul' => '', 'kategori' => 'Berita', 'status' => 'draft', 'tag' => [], 'isi' => ''];
    } else {
        $dasar = [
            'judul'    => $lama['judul'],
            'kategori' => $lama['kategori'],
            'status'   => $lama['status'],
            'tag'      => $lama['tag'] === '' ? [] : explode(',', $lama['tag']),
            'isi'      => $lama['isi'],
        ];
    }
    $in  = susunInput($json, $dasar);
    $err = validasiArtikel($in);
    if ($err) {
        kirimError(400, 'Data tidak valid.', $err);
    }
    if (!$db->updateArtikel($id, $in['judul'], $in['kategori'], $in['status'], implode(',', $in['tag']), $in['isi'])) {
        kirimError(500, 'Gagal memperbarui artikel.');
    }
    kirimJson(200, ['success' => true, 'message' => 'Artikel berhasil diperbarui.']);

} catch (Throwable $e) {
    // Detail hanya ke log; client menerima pesan umum.
    error_log($e->getMessage());
    kirimError(500, 'Terjadi kesalahan pada server.');
}
