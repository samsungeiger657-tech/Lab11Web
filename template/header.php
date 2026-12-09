<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Lab10Web', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>
<header class="topbar">
    <div class="container"><h1>Lab10Web</h1><p>Praktikum 11 — Autentikasi dan Manajemen Sesi PHP</p></div>
</header>
<div class="container layout">
    <?php include __DIR__ . '/sidebar.php'; ?>
    <main class="content">
