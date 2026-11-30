<?php
// Latihan 3
require_once __DIR__ . '/class/Database.php';

function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function tampilkanUsers(Database $db): void
{
    echo "<table border='1' cellpadding='6'><tr><th>ID</th><th>Nama</th><th>Email</th></tr>";
    foreach ($db->getAllUsers() as $u) {
        echo "<tr><td>" . e($u['id']) . "</td><td>" . e($u['nama']) . "</td><td>" . e($u['email']) . "</td></tr>";
    }
    echo "</table>";
}

try {
    $db = new Database();

    echo "<h3>1. Insert user (nama berisi tanda kutip)</h3>";
    $email = uniqid('uji_') . '@mail.com';
    $ok = $db->insertUser("Siti O'Brien", $email);
    echo $ok ? "Insert berhasil." : "Insert gagal.";

    $baris = $db->first("SELECT id FROM users WHERE email = ?", "s", [$email]);
    $id = $baris['id'] ?? 0;

    echo "<h3>2. Baca semua user (setelah insert)</h3>";
    tampilkanUsers($db);

    echo "<h3>3. Delete user dengan ID " . e($id) . "</h3>";
    echo $db->deleteUser((int) $id) ? "Delete berhasil." : "Delete gagal.";

    echo "<h3>4. Baca semua user (setelah delete)</h3>";
    tampilkanUsers($db);

    $db->close();
} catch (Throwable $e) {
    error_log($e->getMessage());
    echo "Terjadi kesalahan pada database.";
}
