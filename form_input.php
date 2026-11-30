<?php
// Bagian 4.2 + Latihan 2: class Form dengan berbagai tipe input
require_once __DIR__ . '/class/Form.php';

$form = new Form("terima.php", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true]);
$form->addField("email", "Email", "email", [], ["required" => true]);
$form->addField("pass", "Password", "password", [], ["required" => true]);
$form->addField("tgl_lahir", "Tanggal Lahir", "date", [], ["required" => true]);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", [
    "L" => "Laki-laki", "P" => "Perempuan"
], ["required" => true]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik",
    "Hindu" => "Hindu", "Budha" => "Budha"
], ["value" => "Islam"]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling"
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["value" => "Cikarang, Bekasi"]);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container">
    <h2>Form Input Mahasiswa</h2>
    <?php $form->displayForm(); ?>
</div>
</body>
</html>
