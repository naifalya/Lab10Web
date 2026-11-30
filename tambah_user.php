<?php
// Bagian 6: integrasi class Form dan class Database.
// Form menghasilkan input, Database menyimpan data, pemrosesan POST dilakukan di halaman ini.
require_once __DIR__ . '/class/Form.php';
require_once __DIR__ . '/class/Database.php';

$pesan = "";
$nama  = "";
$email = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama  = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama wajib diisi dan email harus valid.";
    } else {
        try {
            $db = new Database();
            if ($db->first("SELECT id FROM users WHERE email = ?", "s", [$email])) {
                $pesan = "Email sudah terdaftar.";
            } else {
                $pesan = $db->insertUser($nama, $email) ? "Data berhasil disimpan." : "Data gagal disimpan.";
                if ($pesan === "Data berhasil disimpan.") {
                    $nama = $email = "";
                }
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = "Terjadi kesalahan saat menyimpan data.";
        }
    }
}

$form = new Form("", "Simpan Pengguna");
$form->addField("nama", "Nama Lengkap", "text", [], ["value" => $nama]);
$form->addField("email", "Email", "text", [], ["value" => $email]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pengguna</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <h2>Form Input User (OOP)</h2>
    <p><?= htmlspecialchars($pesan, ENT_QUOTES, "UTF-8") ?></p>
    <?php $form->displayForm(); ?>
</div>
</body>
</html>
