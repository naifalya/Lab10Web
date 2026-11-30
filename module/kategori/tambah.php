<?php
// module/kategori/tambah.php (Create)
$err   = [];
$input = ['nama' => '', 'keterangan' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $err['nama'] = 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        foreach ($input as $k => $_) {
            $input[$k] = trim((string) ($_POST[$k] ?? ''));
        }
        $err = validasiKategori($input);

        if (!$err && $db->first('SELECT id FROM kategori WHERE nama = ?', 's', [$input['nama']])) {
            $err['nama'] = 'Nama kategori sudah ada.';
        }
        if (!$err) {
            $hasil = $db->execute('INSERT INTO kategori (nama, keterangan) VALUES (?, ?)', 'ss', [$input['nama'], $input['keterangan']]);
            set_flash($hasil > 0 ? 'sukses' : 'gagal', $hasil > 0
                ? 'Kategori "' . $input['nama'] . '" berhasil ditambahkan.'
                : 'Kategori gagal disimpan.');
            redirect('kategori/index');
        }
    }
}

$form = buatFormKategori(url('kategori/tambah'), $input, $err);
?>
<section>
    <h2>Tambah Kategori</h2>
    <?php $form->displayForm(); ?>
    <p><a href="<?= e(url('kategori/index')) ?>">Batal</a></p>
</section>
