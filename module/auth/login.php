<?php

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!csrf_valid()) {
        $pesan = 'Permintaan tidak valid. Muat ulang halaman lalu coba lagi.';
    } else {
        try {
            $user = $db->findUserByEmail($email);

            if ($user && $user['password_hash'] !== '' && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                // Jangan simpan password atau hash di session.
                $_SESSION['user'] = [
                    'id'    => (int) $user['id'],
                    'nama'  => $user['nama'],
                    'email' => $user['email'],
                    'role'  => $user['role'],
                ];
                redirect('dashboard/index');
            }
            // Pesan umum: tidak membocorkan apakah email terdaftar.
            $pesan = 'Email atau password tidak sesuai.';
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = 'Terjadi kesalahan saat login.';
        }
    }
}
?>
<section>
    <h2>Login</h2>
    <?php if ($pesan !== ''): ?><div class="alert alert-gagal"><?= e($pesan) ?></div><?php endif; ?>
    <form method="post" action="<?= e(url('auth/login')) ?>">
        <?= csrf_field() ?>
        <p><label>Email<br><input type="email" name="email" required></label></p>
        <p><label>Password<br><input type="password" name="password" required></label></p>
        <button type="submit">Login</button>
    </form>
    <p><a href="<?= e(url('auth/register')) ?>">Belum punya akun? Registrasi</a></p>
</section>
