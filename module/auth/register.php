<?php

$pesan = '';
$input = ['nama' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input['nama']  = trim((string) ($_POST['nama'] ?? ''));
    $input['email'] = trim((string) ($_POST['email'] ?? ''));
    $password   = (string) ($_POST['password'] ?? '');
    $konfirmasi = (string) ($_POST['konfirmasi'] ?? '');

    if (!csrf_valid()) {
        $pesan = 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.';
    } elseif ($input['nama'] === '' || mb_strlen($input['nama']) > 100 || !validasiEmail($input['email']) || mb_strlen($input['email']) > 120) {
        $pesan = 'Nama dan email yang valid wajib diisi.';
    } elseif (strlen($password) < 8) {
        $pesan = 'Password minimal 8 karakter.';
    } elseif ($password !== $konfirmasi) {
        $pesan = 'Konfirmasi password tidak sama.';
    } else {
        try {
            if ($db->findUserByEmail($input['email'])) {
                $pesan = 'Email sudah terdaftar.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                if ($db->registerUser($input['nama'], $input['email'], $hash)) {
                    set_flash('sukses', 'Registrasi berhasil. Silakan login.');
                    redirect('auth/login');
                }
                $pesan = 'Registrasi gagal.';
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = 'Terjadi kesalahan pada proses registrasi.';
        }
    }
}
?>
<section>
    <h2>Registrasi Pengguna</h2>
    <?php if ($pesan !== ''): ?><div class="alert alert-gagal"><?= e($pesan) ?></div><?php endif; ?>
    <form method="post" action="<?= e(url('auth/register')) ?>">
        <?= csrf_field() ?>
        <p><label>Nama<br><input type="text" name="nama" value="<?= e($input['nama']) ?>" required></label></p>
        <p><label>Email<br><input type="email" name="email" value="<?= e($input['email']) ?>" required></label></p>
        <p><label>Password<br><input type="password" name="password" minlength="8" required></label></p>
        <p><label>Konfirmasi Password<br><input type="password" name="konfirmasi" minlength="8" required></label></p>
        <button type="submit">Daftar</button>
    </form>
    <p><a href="<?= e(url('auth/login')) ?>">Sudah punya akun? Login</a></p>
</section>
