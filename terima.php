<?php
// Latihan 2 no. 4: halaman penerima POST, data ditampilkan kembali dengan escaping HTML.
function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Halaman ini hanya menerima data dari form (POST).');
}

$nama   = trim($_POST['nama'] ?? '');
$email  = trim($_POST['email'] ?? '');
$tgl    = trim($_POST['tgl_lahir'] ?? '');
$jk     = $_POST['jenis_kelamin'] ?? '';
$agama  = $_POST['agama'] ?? '';
$hobi   = isset($_POST['hobi']) && is_array($_POST['hobi']) ? $_POST['hobi'] : [];
$alamat = trim($_POST['alamat'] ?? '');

$error = [];
if ($nama === '') $error[] = 'Nama wajib diisi.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $error[] = 'Email tidak valid.';
if (empty($_POST['pass']) || strlen($_POST['pass']) < 6) $error[] = 'Password minimal 6 karakter.';
$d = DateTime::createFromFormat('Y-m-d', $tgl);
if (!$d || $d->format('Y-m-d') !== $tgl) $error[] = 'Tanggal lahir tidak valid.';
if (!in_array($jk, ['L', 'P'], true)) $error[] = 'Jenis kelamin wajib dipilih.';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Diterima</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <h2>Data yang Diterima</h2>
    <?php if ($error): ?>
        <?php foreach ($error as $m): ?><div class="alert alert-gagal"><?= e($m) ?></div><?php endforeach; ?>
    <?php else: ?>
        <table class="tabel-info">
            <tr><th>Nama</th><td><?= e($nama) ?></td></tr>
            <tr><th>Email</th><td><?= e($email) ?></td></tr>
            <tr><th>Password</th><td>(tidak ditampilkan)</td></tr>
            <tr><th>Tanggal Lahir</th><td><?= e($tgl) ?></td></tr>
            <tr><th>Jenis Kelamin</th><td><?= e($jk === 'L' ? 'Laki-laki' : 'Perempuan') ?></td></tr>
            <tr><th>Agama</th><td><?= e($agama) ?></td></tr>
            <tr><th>Hobi</th><td><?= e($hobi ? implode(', ', $hobi) : '-') ?></td></tr>
            <tr><th>Alamat</th><td><?= nl2br(e($alamat)) ?></td></tr>
        </table>
    <?php endif; ?>
    <p><a href="form_input.php">Kembali ke form</a></p>
</div>
</body>
</html>
