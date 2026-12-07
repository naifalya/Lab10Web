<?php

Auth::requireRole('admin');
?>
<section>
    <h2>Kelola (Khusus Admin)</h2>
    <p>Halaman ini hanya dapat dibuka oleh role admin.</p>
    <p><a href="<?= e(url('user/index')) ?>">Kelola Data User</a></p>
</section>
