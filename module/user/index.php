<?php
// module/user/index.php (Read). Memakai method getAllUsers() dari class Database.
$users = $db->getAllUsers();
?>
<section>
    <h2>Data User</h2>
    <p><a class="tombol" href="<?= e(url('user/tambah')) ?>">Tambah User</a></p>
    <table>
        <tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>
        <?php if ($users): ?>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= e($u['id']) ?></td>
                    <td><?= e($u['nama']) ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td class="aksi">
                        <form method="post" action="<?= e(url('user/hapus')) ?>"
                              onsubmit="return confirm('Yakin hapus user ini?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= e($u['id']) ?>">
                            <button type="submit" class="tombol-hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">Belum ada data</td></tr>
        <?php endif; ?>
    </table>
</section>
