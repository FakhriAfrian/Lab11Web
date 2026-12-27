<?php
$db = new Database();
$id = queryId();
$old = $id ? $db->get('kategori', ['id' => $id]) : null;
if (!$old) {
    setFlash('error', 'Kategori tidak ditemukan.');
    redirect('kategori/index');
}
require __DIR__ . '/_form.php';
