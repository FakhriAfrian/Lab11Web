<?php
// Latihan 2 - penggunaan class Form (date, required, default)
require_once __DIR__ . '/../class/Form.php';

$form = new Form("simpan.php", "Simpan Data");
$form->addField("nama", "Nama Lengkap", "text", [], ["required" => true, "default" => "Fakhri Afrian"]);
$form->addField("email", "Email", "email", [], ["required" => true]);
$form->addField("pass", "Password", "password", [], ["required" => true]);
$form->addField("tanggal_lahir", "Tanggal Lahir", "date", [], ["required" => true]);
$form->addField("jenis_kelamin", "Jenis Kelamin", "radio", ["L" => "Laki-laki", "P" => "Perempuan"], ["required" => true]);
$form->addField("agama", "Agama", "select", [
    "Islam" => "Islam", "Kristen" => "Kristen", "Katolik" => "Katolik",
    "Hindu" => "Hindu", "Budha" => "Budha",
], ["default" => "Islam"]);
$form->addField("hobi", "Hobi", "checkbox", [
    "Membaca" => "Membaca", "Coding" => "Coding", "Traveling" => "Traveling",
]);
$form->addField("alamat", "Alamat Lengkap", "textarea", [], ["default" => "Bekasi"]);
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Form Mahasiswa</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body><main class="container">
<h2>Form Input Mahasiswa</h2>
<section class="kartu"><?php $form->displayForm(); ?></section>
</main></body>
</html>
