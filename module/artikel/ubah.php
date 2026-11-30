<?php
// module/artikel/ubah.php (Update)
$id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$data = ($id && $id > 0) ? $db->getArtikel($id) : null;
if (!$data) {
    set_flash('gagal', 'Artikel tidak ditemukan.');
    redirect('artikel/index');
}

$err   = [];
$input = [
    'judul'    => $data['judul'],
    'kategori' => $data['kategori'],
    'status'   => $data['status'],
    'tag'      => $data['tag'] === '' ? [] : explode(',', $data['tag']),
    'isi'      => $data['isi'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $err['judul'] = 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $input = inputArtikelDariPost();
        $err   = validasiArtikel($input);
        if (!$err) {
            $ok = $db->updateArtikel($id, $input['judul'], $input['kategori'], $input['status'], implode(',', $input['tag']), $input['isi']);
            set_flash($ok ? 'sukses' : 'gagal', $ok ? 'Artikel berhasil diubah.' : 'Artikel gagal diubah.');
            redirect('artikel/index');
        }
    }
}

$form = buatFormArtikel(url('artikel/ubah', ['id' => $id]), $input, $err);
?>
<section>
    <h2>Ubah Artikel</h2>
    <?php $form->displayForm(); ?>
    <p><a href="<?= e(url('artikel/index')) ?>">Batal</a></p>
</section>
