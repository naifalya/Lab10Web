<?php
// module/kategori/ubah.php (Update)
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    set_flash('gagal', 'ID kategori tidak valid.');
    redirect('kategori/index');
}

$data = $db->first('SELECT * FROM kategori WHERE id = ?', 'i', [$id]);
if (!$data) {
    set_flash('gagal', 'Data kategori tidak ditemukan.');
    redirect('kategori/index');
}

$err   = [];
$input = ['nama' => $data['nama'], 'keterangan' => (string) $data['keterangan']];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $err['nama'] = 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        foreach ($input as $k => $_) {
            $input[$k] = trim((string) ($_POST[$k] ?? ''));
        }
        $err = validasiKategori($input);

        // Nama harus unik, kecuali milik kategori ini sendiri
        if (!$err && $db->first('SELECT id FROM kategori WHERE nama = ? AND id <> ?', 'si', [$input['nama'], $id])) {
            $err['nama'] = 'Nama kategori sudah ada.';
        }
        if (!$err) {
            $hasil = $db->execute('UPDATE kategori SET nama = ?, keterangan = ? WHERE id = ?', 'ssi', [$input['nama'], $input['keterangan'], $id]);
            set_flash($hasil >= 0 ? 'sukses' : 'gagal', $hasil >= 0
                ? 'Kategori "' . $input['nama'] . '" berhasil diubah.'
                : 'Kategori gagal diubah.');
            redirect('kategori/index');
        }
    }
}

$form = buatFormKategori(url('kategori/ubah', ['id' => $id]), $input, $err);
?>
<section>
    <h2>Ubah Kategori</h2>
    <?php $form->displayForm(); ?>
    <p><a href="<?= e(url('kategori/index')) ?>">Batal</a></p>
</section>
