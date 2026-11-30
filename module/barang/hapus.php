<?php
// module/barang/hapus.php (Delete). Hanya menerima POST dengan token CSRF yang valid.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    set_flash('gagal', 'Penghapusan harus dilakukan lewat tombol Hapus pada daftar barang.');
    redirect('barang/index');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    set_flash('gagal', 'ID barang tidak valid.');
    redirect('barang/index');
}

$hasil = $db->execute('DELETE FROM data_barang WHERE id_barang = ?', 'i', [$id]);
if ($hasil > 0) {
    set_flash('sukses', 'Barang berhasil dihapus.');
} else {
    set_flash('gagal', 'Data barang tidak ditemukan.');
}
redirect('barang/index');
