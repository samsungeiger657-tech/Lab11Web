<?php
$db = new Database();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$item = $db->getArticle($id);
if (!$item) {
    http_response_code(404);
    echo '<section class="panel"><h2>Artikel tidak ditemukan.</h2></section>';
    return;
}
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    if ($judul === '' || $isi === '') {
        $pesan = 'Judul dan isi artikel wajib diisi.';
    } else {
        $db->updateArticle($id, $judul, $isi);
        header('Location: ' . BASE_URL . '/artikel/index');
        exit;
    }
}
?>
<section class="panel"><h2>Ubah Artikel</h2>
<?php if ($pesan): ?><p class="notice"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="post">
<label>Judul</label><input type="text" name="judul" maxlength="200" value="<?= htmlspecialchars($item['judul'], ENT_QUOTES, 'UTF-8') ?>" required>
<label>Isi Artikel</label><textarea name="isi" rows="7" required><?= htmlspecialchars($item['isi'], ENT_QUOTES, 'UTF-8') ?></textarea>
<button type="submit">Perbarui</button>
</form></section>
