<?php
// Latihan 3 - uji koneksi
require_once __DIR__ . '/../class/Database.php';
try {
    $db = new Database();
    echo "Koneksi database berhasil.";
} catch (RuntimeException $e) {
    echo $e->getMessage();
}
