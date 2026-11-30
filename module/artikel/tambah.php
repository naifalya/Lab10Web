<?php
// module/artikel/tambah.php (Create): Form + validasi server + Database
$err   = [];
$input = ['judul' => '', 'kategori' => 'Berita', 'status' => 'draft', 'tag' => [], 'isi' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $err['judul'] = 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $input = inputArtikelDariPost();
        $err   = validasiArtikel($input);
        if (!$err) {
            $ok = $db->insertArtikel($input['judul'], $input['kategori'], $input['status'], implode(',', $input['tag']), $input['isi']);
            set_flash($ok ? 'sukses' : 'gagal', $ok ? 'Artikel berhasil ditambahkan.' : 'Artikel gagal disimpan.');
            redirect('artikel/index');
        }
    }
}

$form = buatFormArtikel(url('artikel/tambah'), $input, $err);
?>
<section>
    <h2>Tambah Artikel</h2>
    <?php $form->displayForm(); ?>
    <p><a href="<?= e(url('artikel/index')) ?>">Batal</a></p>
</section>
