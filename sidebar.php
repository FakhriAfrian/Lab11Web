<?php
$menu = [
    "Umum" => ["home/index" => "Home", "home/profil" => "Tentang Pembuat"],
    "Data" => ["buku/index" => "Data Buku", "artikel/index" => "Daftar Artikel", "kategori/index" => "Daftar Kategori"],
];
if (Auth::check()) {
    $menu["Akun"] = ["dashboard/index" => "Dashboard", "profil/index" => "Profil Saya"];
    $menu["Tambah Data"] = ["buku/tambah" => "Tambah Buku", "artikel/tambah" => "Tambah Artikel", "kategori/tambah" => "Tambah Kategori"];
    if (Auth::user()["role"] === "admin") {
        $menu["Admin"] = ["admin/kelola" => "Kelola Pengguna"];
    }
} else {
    $menu["Akun"] = ["auth/login" => "Login", "auth/register" => "Registrasi"];
}
?>
<nav class="sidebar">
  <?php foreach ($menu as $grup => $items): ?>
    <h3><?= e($grup) ?></h3>
    <?php foreach ($items as $route => $label): ?>
      <a href="<?= e(url($route)) ?>"<?= $route === $routeKey ? ' class="aktif"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
  <?php endforeach; ?>
  <?php if (Auth::check()): ?>
    <form method="post" action="<?= e(url('auth/logout')) ?>">
      <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
      <button class="btn btn-kecil btn-garis btn-blok">Logout</button>
    </form>
  <?php endif; ?>
</nav>
