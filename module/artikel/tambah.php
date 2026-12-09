<?php
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    if ($judul === '' || $isi === '') {
        $pesan = 'Judul dan isi artikel wajib diisi.';
    } else {
        try {
            $db = new Database();
            $db->addArticle($judul, $isi, (int)Auth::user()['id']);
            header('Location: ' . BASE_URL . '/artikel/index');
            exit;
        } catch (Throwable $e) {
            error_log($e->getMessage());
            $pesan = 'Artikel gagal disimpan.';
        }
    }
}
?>
<section class="panel"><h2>Tambah Artikel</h2>
<?php if ($pesan): ?><p class="notice"><?= htmlspecialchars($pesan, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
<form method="post">
<label>Judul</label><input type="text" name="judul" maxlength="200" required>
<label>Isi Artikel</label><textarea name="isi" rows="7" required></textarea>
<button type="submit">Simpan</button>
</form></section>
