<?php
// Praktikum 13: daftar artikel dengan pagination dan pencarian AJAX.
// Data diambil oleh assets/js/artikel-list.js dari api/artikel-list.php.
?>
<section>
    <h2>Daftar Artikel</h2>

    <?php if (Auth::check()): ?>
        <p><a class="tombol" href="<?= e(url('artikel/tambah')) ?>">Tambah Artikel</a></p>
    <?php endif; ?>

    <p>
        <label for="keyword">Cari judul artikel</label>
        <input type="text" id="keyword" maxlength="100" placeholder="Ketik judul..." autocomplete="off">
    </p>
    <p id="status" aria-live="polite"></p>

    <table id="tabel-artikel"
           data-api="<?= e(url('api/artikel-list.php')) ?>"
           data-url-ubah="<?= e(url('artikel/ubah')) ?>"
           data-url-hapus="<?= e(url('artikel/hapus')) ?>"
           data-csrf="<?= e(csrf_token()) ?>"
           data-ubah="<?= Auth::check() ? 1 : 0 ?>"
           data-hapus="<?= Auth::isAdmin() ? 1 : 0 ?>">
        <thead>
            <tr>
                <th>No</th><th>Judul</th><th>Kategori</th><th>Status</th><th>Tag</th><th>Dibuat</th>
                <?php if (Auth::check()): ?><th>Aksi</th><?php endif; ?>
            </tr>
        </thead>
        <tbody></tbody>
    </table>

    <nav id="pagination" aria-label="Navigasi halaman"></nav>
</section>
<script src="<?= e(asset('js/artikel-list.js')) ?>" defer></script>
