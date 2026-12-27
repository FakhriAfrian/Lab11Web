<?php
// Hanya lewat POST + token CSRF agar tidak bisa dipicu oleh tautan dari situs lain.
if (!isPost() || !csrfValid()) {
    redirect('home/index');
}
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), "",
        time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();
redirect('auth/login', ['keluar' => 1]);
