<?php
// module/barang/tambah.php (Create). Form dibangun dengan class Form, data disimpan lewat class Database.
$err   = [];
$input = ['nama' => '', 'kategori' => 'Elektronik', 'harga_jual' => '', 'harga_beli' => '', 'stok' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $err['nama'] = 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        foreach ($input as $k => $_) {
            $input[$k] = trim((string) ($_POST[$k] ?? ''));
        }
        $err = validasiBarang($input);

        [$gambar, $errGambar] = simpanGambar($_FILES['file_gambar'] ?? []);
        if ($errGambar) {
            $err['gambar'] = $errGambar;
        }

        if (!$err) {
            $hasil = $db->execute(
                'INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok) VALUES (?, ?, ?, ?, ?, ?)',
                'sssddi',
                [$input['kategori'], $input['nama'], $gambar, (float) $input['harga_beli'], (float) $input['harga_jual'], (int) $input['stok']]
            );
            if ($hasil > 0) {
                set_flash('sukses', 'Barang "' . $input['nama'] . '" berhasil ditambahkan.');
            } else {
                set_flash('gagal', 'Barang gagal disimpan.');
            }
            redirect('barang/index');
        }
    }
}

$form = buatFormBarang(url('barang/tambah'), $input, $err);
?>
<section>
    <h2>Tambah Barang</h2>
    <?php $form->displayForm(); ?>
    <p><a href="<?= e(url('barang/index')) ?>">Batal</a></p>
</section>
