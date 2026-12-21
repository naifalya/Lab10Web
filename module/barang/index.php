<?php
// module/barang/index.php (Read). Variabel $db berasal dari index.php (front controller).
$barang = $db->get('SELECT * FROM data_barang ORDER BY id_barang');
?>
<section>
    <h2>Data Barang</h2>
    <?php if (Auth::check()): ?>
        <p><a class="tombol" href="<?= e(url('barang/tambah')) ?>">Tambah Barang</a></p>
    <?php endif; ?>

    <table>
        <tr>
            <th>Gambar</th><th>Nama Barang</th><th>Kategori</th>
            <th>Harga Beli</th><th>Harga Jual</th><th>Stok</th><?php if (Auth::check()): ?><th>Aksi</th><?php endif; ?>
        </tr>
        <?php if ($barang): ?>
            <?php foreach ($barang as $row): ?>
                <tr>
                    <td>
                        <?php if ($row['gambar']): ?>
                            <img src="<?= e(gambarUrl($row['gambar'])) ?>" alt="<?= e($row['nama']) ?>" width="80">
                        <?php else: ?>-<?php endif; ?>
                    </td>
                    <td><?= e($row['nama']) ?></td>
                    <td><?= e($row['kategori']) ?></td>
                    <td><?= e(formatRupiah((float) $row['harga_beli'])) ?></td>
                    <td><?= e(formatRupiah((float) $row['harga_jual'])) ?></td>
                    <td><?= e($row['stok']) ?></td>
                    <?php if (Auth::check()): ?>
                    <td class="aksi">
                        <a href="<?= e(url('barang/ubah', ['id' => $row['id_barang']])) ?>">Ubah</a>
                        <?php if (Auth::isAdmin()): ?>
                        <form method="post" action="<?= e(url('barang/hapus')) ?>"
                              onsubmit="return confirm('Yakin hapus barang ini?')">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= e($row['id_barang']) ?>">
                            <button type="submit" class="tombol-hapus">Hapus</button>
                        </form>
                        <?php endif; ?>
                    </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="7">Belum ada data</td></tr>
        <?php endif; ?>
    </table>
</section>
