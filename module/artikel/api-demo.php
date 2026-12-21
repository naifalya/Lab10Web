<?php
?>
<section>
    <h2>Daftar Artikel dari API</h2>

    <?php if (!Auth::check()): ?>
        <p class="alert alert-gagal">
            Anda belum login. Daftar artikel tetap dapat dibaca, tetapi menambah, mengubah,
            dan menghapus akan ditolak API dengan status 401.
            <a href="<?= e(url('auth/login')) ?>">Login</a>
        </p>
    <?php endif; ?>

    <h3>Form Artikel</h3>
    <form id="form-artikel">
        <div class="input">
            <label for="judul">Judul</label>
            <input type="text" id="judul" maxlength="200" required>
        </div>
        <div class="input">
            <label for="kategori">Kategori</label>
            <select id="kategori">
                <?php foreach (DAFTAR_KATEGORI_ARTIKEL as $k): ?>
                    <option value="<?= e($k) ?>"><?= e($k) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="input">
            <label for="status">Status</label>
            <select id="status">
                <?php foreach (DAFTAR_STATUS_ARTIKEL as $nilai => $label): ?>
                    <option value="<?= e($nilai) ?>"><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="input">
            <label for="isi">Isi</label>
            <textarea id="isi" rows="4" required></textarea>
        </div>
        <button type="submit" id="tombol-simpan">Simpan Artikel</button>
        <button type="button" id="tombol-batal" hidden>Batal</button>
    </form>
    <p id="pesan-api" aria-live="polite"></p>

    <h3>Data dari API</h3>
    <div id="daftar-artikel" aria-live="polite"
         data-api="<?= e(url('api/artikel.php')) ?>"
         data-csrf="<?= e(csrf_token()) ?>"
         data-ubah="<?= Auth::check() ? 1 : 0 ?>"
         data-hapus="<?= Auth::isAdmin() ? 1 : 0 ?>">
        Data akan dimuat...
    </div>
</section>
<script src="<?= e(asset('js/artikel-api.js')) ?>" defer></script>
