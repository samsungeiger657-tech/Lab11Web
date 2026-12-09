<?php
$db = new Database();
$artikel = $db->getArticles();
?>
<section class="panel">
<h2>Daftar Artikel</h2>
<?php if (Auth::check()): ?><p><a class="button-link" href="<?= BASE_URL ?>/artikel/tambah">+ Tambah Artikel</a></p><?php endif; ?>
<?php if (!$artikel): ?>
<p>Belum ada artikel.</p>
<?php else: ?>
<?php foreach ($artikel as $item): ?>
<article class="article">
    <h3><?= htmlspecialchars($item['judul'], ENT_QUOTES, 'UTF-8') ?></h3>
    <p><?= nl2br(htmlspecialchars($item['isi'], ENT_QUOTES, 'UTF-8')) ?></p>
    <small>Penulis: <?= htmlspecialchars($item['nama_penulis'] ?? 'Tidak diketahui', ENT_QUOTES, 'UTF-8') ?></small>
    <?php if (Auth::check()): ?>
    <div class="actions">
        <a href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int)$item['id'] ?>">Ubah</a>
        <form method="post" action="<?= BASE_URL ?>/artikel/hapus" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
            <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
            <button class="danger" type="submit">Hapus</button>
        </form>
    </div>
    <?php endif; ?>
</article>
<?php endforeach; ?>
<?php endif; ?>
</section>
