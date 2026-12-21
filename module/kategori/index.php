<?php
// module/kategori/index.php (Read)
$kategori = $db->get('SELECT id, nama, keterangan FROM kategori ORDER BY nama');
?>
<section>
    <h2>Data Kategori</h2>
    <?php if (Auth::check()): ?>
        <p><a class="tombol" href="<?= e(url('kategori/tambah')) ?>">Tambah Kategori</a></p>
    <?php endif; ?>
    <table>
        <tr><th>No</th><th>Nama</th><th>Keterangan</th><?php if (Auth::check()): ?><th>Aksi</th><?php endif; ?></tr>
        <?php if ($kategori): ?>
            <?php foreach ($kategori as $i => $k): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= e($k['nama']) ?></td>
                    <td><?= e($k['keterangan']) ?></td>
                    <?php if (Auth::check()): ?><td class="aksi"><a href="<?= e(url('kategori/ubah', ['id' => $k['id']])) ?>">Ubah</a></td><?php endif; ?>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">Belum ada data</td></tr>
        <?php endif; ?>
    </table>
</section>
