<?php $user = Auth::user(); ?>
<section class="panel">
<h2>Profil Pengguna</h2>
<p>Nama: <?= htmlspecialchars($user['nama'], ENT_QUOTES, 'UTF-8') ?></p>
<p>Email: <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></p>
<p>Role: <?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?></p>
</section>
