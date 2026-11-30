<?php
// module/artikel/hapus.php (Delete): hanya POST + token CSRF
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    set_flash('gagal', 'Penghapusan harus dilakukan lewat tombol Hapus pada daftar artikel.');
    redirect('artikel/index');
}
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    set_flash('gagal', 'ID artikel tidak valid.');
    redirect('artikel/index');
}
if ($db->deleteArtikel($id)) {
    set_flash('sukses', 'Artikel berhasil dihapus.');
} else {
    set_flash('gagal', 'Artikel tidak ditemukan.');
}
redirect('artikel/index');
