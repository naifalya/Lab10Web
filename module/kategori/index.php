<?php
// module/kategori/index.php (Read)
$kategori = $db->get('SELECT id, nama, keterangan FROM kategori ORDER BY nama');
?>
<section>
    <h2>Data Kategori</h2>
    <p><a class="tombol" href="<?= e(url('kategori/tambah')) ?>">Tambah Kategori</a></p>
    <table>
        <tr><th>No</th><th>Nama</th><th>Keterangan</th><th>Aksi</th></tr>
        <?php if ($kategori): ?>
            <?php foreach ($kategori as $i => $k): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($k['nama']) ?></td>
                    <td><?= e($k['keterangan']) ?></td>
                    <td class="aksi"><a href="<?= e(url('kategori/ubah', ['id' => $k['id']])) ?>">Ubah</a></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">Belum ada data</td></tr>
        <?php endif; ?>
    </table>
</section>
