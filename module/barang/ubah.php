<?php
// module/barang/ubah.php (Update)
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    set_flash('gagal', 'ID barang tidak valid.');
    redirect('barang/index');
}

$data = $db->first('SELECT * FROM data_barang WHERE id_barang = ?', 'i', [$id]);
if (!$data) {
    set_flash('gagal', 'Data barang tidak ditemukan.');
    redirect('barang/index');
}

$err   = [];
$input = [
    'nama'       => $data['nama'],
    'kategori'   => $data['kategori'],
    'harga_jual' => (string) (int) $data['harga_jual'],
    'harga_beli' => (string) (int) $data['harga_beli'],
    'stok'       => (string) $data['stok'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $err['nama'] = 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        foreach ($input as $k => $_) {
            $input[$k] = trim((string) ($_POST[$k] ?? ''));
        }
        $err = validasiBarang($input);

        [$gambarBaru, $errGambar] = simpanGambar($_FILES['file_gambar'] ?? []);
        if ($errGambar) {
            $err['gambar'] = $errGambar;
        }

        if (!$err) {
            // Gambar hanya diganti jika pengguna memilih file baru
            $gambar = $gambarBaru ?? $data['gambar'];
            $hasil = $db->execute(
                'UPDATE data_barang SET kategori = ?, nama = ?, gambar = ?, harga_beli = ?, harga_jual = ?, stok = ? WHERE id_barang = ?',
                'sssddii',
                [$input['kategori'], $input['nama'], $gambar, (float) $input['harga_beli'], (float) $input['harga_jual'], (int) $input['stok'], $id]
            );
            set_flash($hasil >= 0 ? 'sukses' : 'gagal', $hasil >= 0
                ? 'Barang "' . $input['nama'] . '" berhasil diubah.'
                : 'Barang gagal diubah.');
            redirect('barang/index');
        }
    }
}

$form = buatFormBarang(url('barang/ubah', ['id' => $id]), $input, $err, true);
?>
<section>
    <h2>Ubah Barang</h2>
    <?php if ($data['gambar']): ?>
        <p>Gambar saat ini: <img src="<?= e(gambarUrl($data['gambar'])) ?>" alt="<?= e($data['nama']) ?>" width="80"></p>
    <?php endif; ?>
    <?php $form->displayForm(); ?>
    <p><a href="<?= e(url('barang/index')) ?>">Batal</a></p>
</section>
