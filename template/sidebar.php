<nav class="sidebar">
<?php if (Auth::check()): ?>
    <a href="<?= e(url('dashboard/index')) ?>" class="<?= ($current ?? '') === 'dashboard/index' ? 'active' : '' ?>">Dashboard</a>
    <a href="<?= e(url('profil/index')) ?>" class="<?= ($current ?? '') === 'profil/index' ? 'active' : '' ?>">Profil</a>
    <a href="<?= e(url('artikel/index')) ?>" class="<?= ($current ?? '') === 'artikel/index' ? 'active' : '' ?>">Daftar Artikel</a>
    <a href="<?= e(url('artikel/tambah')) ?>" class="<?= ($current ?? '') === 'artikel/tambah' ? 'active' : '' ?>">Tambah Artikel</a>
    <a href="<?= e(url('artikel/api-demo')) ?>" class="<?= ($current ?? '') === 'artikel/api-demo' ? 'active' : '' ?>">Demo API</a>
    <a href="<?= e(url('barang/index')) ?>" class="<?= is_active($current ?? '', 'barang') ? 'active' : '' ?>">Data Barang</a>
    <a href="<?= e(url('kategori/index')) ?>" class="<?= is_active($current ?? '', 'kategori') ? 'active' : '' ?>">Kategori</a>
    <?php if (Auth::isAdmin()): ?>
        <a href="<?= e(url('user/index')) ?>" class="<?= is_active($current ?? '', 'user') ? 'active' : '' ?>">Data User</a>
        <a href="<?= e(url('admin/kelola')) ?>" class="<?= ($current ?? '') === 'admin/kelola' ? 'active' : '' ?>">Kelola (Admin)</a>
    <?php endif; ?>
    <a href="<?= e(url('auth/logout')) ?>">Logout (<?= e(Auth::user()['nama']) ?>)</a>
<?php else: ?>
    <a href="<?= e(url('artikel/index')) ?>" class="<?= ($current ?? '') === 'artikel/index' ? 'active' : '' ?>">Daftar Artikel</a>
    <a href="<?= e(url('artikel/api-demo')) ?>" class="<?= ($current ?? '') === 'artikel/api-demo' ? 'active' : '' ?>">Demo API</a>
    <a href="<?= e(url('barang/index')) ?>" class="<?= is_active($current ?? '', 'barang') ? 'active' : '' ?>">Data Barang</a>
    <a href="<?= e(url('kategori/index')) ?>" class="<?= is_active($current ?? '', 'kategori') ? 'active' : '' ?>">Kategori</a>
    <a href="<?= e(url('auth/login')) ?>" class="<?= ($current ?? '') === 'auth/login' ? 'active' : '' ?>">Login</a>
    <a href="<?= e(url('auth/register')) ?>" class="<?= ($current ?? '') === 'auth/register' ? 'active' : '' ?>">Registrasi</a>
<?php endif; ?>
</nav>
