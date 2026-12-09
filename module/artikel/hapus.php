<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode tidak diizinkan.');
}
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $db = new Database();
    $db->deleteArticle($id);
}
header('Location: ' . BASE_URL . '/artikel/index');
exit;
