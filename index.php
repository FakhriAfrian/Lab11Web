<?php
/**
 * index.php - front controller dan router.
 * Fakhri Afrian - 312410074 - Universitas Pelita Bangsa
 */
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start(); // paling awal, sebelum ada output

require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";
require_once __DIR__ . "/class/Auth.php";
require_once __DIR__ . "/helpers/functions.php";

define('APP_NAME', 'Toko Buku Kampus');
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

$path     = $_SERVER["PATH_INFO"] ?? "/home/index";
$segments = array_values(array_filter(explode("/", trim($path, "/")), 'strlen'));
$module   = $segments[0] ?? "home";
$page     = $segments[1] ?? "index";

// Whitelist route => judul halaman
$routes = [
    "home/index"      => "Home",
    "home/profil"     => "Tentang Pembuat",
    "auth/register"   => "Registrasi",
    "auth/login"      => "Login",
    "auth/logout"     => "Logout",
    "dashboard/index" => "Dashboard",
    "profil/index"    => "Profil Saya",
    "admin/kelola"    => "Kelola Pengguna",
    "buku/index"      => "Data Buku",
    "buku/tambah"     => "Tambah Buku",
    "buku/ubah"       => "Ubah Buku",
    "buku/hapus"      => "Hapus Buku",
    "artikel/index"   => "Daftar Artikel",
    "artikel/tambah"  => "Tambah Artikel",
    "artikel/ubah"    => "Ubah Artikel",
    "artikel/hapus"   => "Hapus Artikel",
    "kategori/index"  => "Daftar Kategori",
    "kategori/tambah" => "Tambah Kategori",
    "kategori/ubah"   => "Ubah Kategori",
    "kategori/hapus"  => "Hapus Kategori",
];
$protectedRoutes = [
    "dashboard/index", "profil/index",
    "buku/tambah", "buku/ubah", "buku/hapus",
    "artikel/tambah", "artikel/ubah", "artikel/hapus",
    "kategori/tambah", "kategori/ubah", "kategori/hapus",
];
$adminRoutes = ["admin/kelola"];

$routeKey = $module . "/" . $page;
$found    = isset($routes[$routeKey]) && count($segments) <= 2;
$title    = $found ? $routes[$routeKey] : "404";

// Pemeriksaan akses dilakukan di server, sebelum modul dijalankan.
if ($found && in_array($routeKey, $protectedRoutes, true)) {
    Auth::requireLogin();
}
if ($found && in_array($routeKey, $adminRoutes, true)) {
    Auth::requireRole('admin');
}

// Modul ditampung di buffer agar redirect masih bisa dilakukan sebelum HTML terkirim.
ob_start();
try {
    if ($found) {
        // Path dibentuk hanya dari kunci yang sudah lolos whitelist.
        require __DIR__ . "/module/" . $routeKey . ".php";
    } else {
        http_response_code(404);
        echo "<section class=\"kartu\"><h2>404 - Modul atau halaman tidak ditemukan</h2></section>";
    }
    $content = ob_get_clean();
} catch (RuntimeException $e) {
    ob_end_clean();
    error_log($e->getMessage());
    http_response_code(500);
    $content = "<section class=\"kartu\"><h2>Terjadi kesalahan database.</h2><p>Periksa MySQL dan config.php.</p></section>";
}

include __DIR__ . "/template/header.php";
echo $content;
include __DIR__ . "/template/footer.php";
