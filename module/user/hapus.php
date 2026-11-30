<?php
// module/user/hapus.php: hanya POST + token CSRF.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    set_flash('gagal', 'Penghapusan harus dilakukan lewat tombol Hapus pada daftar user.');
    redirect('user/index');
}
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    set_flash('gagal', 'ID user tidak valid.');
    redirect('user/index');
}
if ($db->deleteUser($id)) {
    set_flash('sukses', 'User berhasil dihapus.');
} else {
    set_flash('gagal', 'Data user tidak ditemukan.');
}
redirect('user/index');
