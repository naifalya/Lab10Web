<nav class="sidebar">
    <a href="<?= e(url('artikel/index')) ?>" class="<?= ($current ?? '') === 'artikel/index' ? 'active' : '' ?>">Daftar Artikel</a>
    <a href="<?= e(url('artikel/tambah')) ?>" class="<?= ($current ?? '') === 'artikel/tambah' ? 'active' : '' ?>">Tambah Artikel</a>
    <a href="<?= e(url('barang/index')) ?>" class="<?= is_active($current ?? '', 'barang') ? 'active' : '' ?>">Data Barang</a>
    <a href="<?= e(url('kategori/index')) ?>" class="<?= is_active($current ?? '', 'kategori') ? 'active' : '' ?>">Kategori</a>
    <a href="<?= e(url('user/index')) ?>" class="<?= is_active($current ?? '', 'user') ? 'active' : '' ?>">Data User</a>
</nav>
