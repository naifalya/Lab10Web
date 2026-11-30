<?php
// module/user/tambah.php: integrasi class Form + class Database (bagian 6 modul).
$err   = [];
$input = ['nama' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        $err['nama'] = 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        $input['nama']  = trim((string) ($_POST['nama'] ?? ''));
        $input['email'] = trim((string) ($_POST['email'] ?? ''));

        if ($input['nama'] === '' || mb_strlen($input['nama']) > 100) {
            $err['nama'] = 'Nama wajib diisi (maksimal 100 karakter).';
        }
        if (!validasiEmail($input['email']) || mb_strlen($input['email']) > 120) {
            $err['email'] = 'Email harus valid.';
        }

        if (!$err) {
            // Email bersifat UNIQUE; cek dulu agar pesan kesalahan jelas.
            if ($db->first('SELECT id FROM users WHERE email = ?', 's', [$input['email']])) {
                $err['email'] = 'Email sudah terdaftar.';
            } elseif ($db->insertUser($input['nama'], $input['email'])) {
                set_flash('sukses', 'User "' . $input['nama'] . '" berhasil disimpan.');
                redirect('user/index');
            } else {
                $err['nama'] = 'Data gagal disimpan.';
            }
        }
    }
}

$form = new Form(url('user/tambah'), 'Simpan Pengguna');
$form->addRaw(csrf_field());
$form->addField('nama', 'Nama Lengkap', 'text', [], ['value' => $input['nama'], 'error' => $err['nama'] ?? '']);
$form->addField('email', 'Email', 'text', [], ['value' => $input['email'], 'error' => $err['email'] ?? '']);
?>
<section>
    <h2>Form Input User (OOP)</h2>
    <?php $form->displayForm(); ?>
    <p><a href="<?= e(url('user/index')) ?>">Batal</a></p>
</section>
