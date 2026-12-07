<?php $user = Auth::user(); ?>
<section>
    <h2>Dashboard</h2>
    <p>Selamat datang, <?= e($user['nama']) ?>.</p>
    <p>Email: <?= e($user['email']) ?></p>
    <p>Role: <?= e($user['role']) ?></p>
    <p><a href="<?= e(url('auth/logout')) ?>">Logout</a></p>
</section>
