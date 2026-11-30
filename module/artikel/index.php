<?php
$daftar = $db->getAllArtikel();
?>
<section>
    <h2>Daftar Artikel</h2>
    <p><a class="tombol" href="<?= e(url('artikel/tambah')) ?>">Tambah Artikel</a></p>
    <table>
        <tr><th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Dibuat</th><th>Aksi</th></tr>
        <?php if ($daftar): ?>
            <?php foreach ($daftar as $i => $a): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($a['judul']) ?></td>
                    <td><?= e($a['kategori']) ?></td>
                    <td><?= e(DAFTAR_STATUS_ARTIKEL[$a['status']] ?? $a['status']) ?></td>
                    <td><?= e(str_replace(',', ', ', (string) $a['tag'])) ?></td>
                    <td><?= e($a['created_at']) ?></td>
                    <td class="aksi">
                        <a href="<?= e(url('artikel/ubah', ['id' => $a['id']])) ?>">Ubah</a>
                        <form method="post" action="<?= e(url('artikel/hapus')) ?>"
                              onsubmit="return confirm('Hapus artikel ini?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= e($a['id']) ?>">
                            <button type="submit" class="tombol-hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="7">Belum ada artikel.</td></tr>
        <?php endif; ?>
    </table>
</section>
