<?php $user = Auth::user(); ?>
<section class="panel">
<h2>Dashboard</h2>
<p>Selamat datang, <strong><?= htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8') ?></strong>.</p>
<p>Email: <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></p>
<p>Role: <?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?></p>
<p>Status: Anda sudah berhasil login.</p>
</section>
