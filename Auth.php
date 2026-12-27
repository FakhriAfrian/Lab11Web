<?php
/**
 * Class Auth - pemeriksaan status login dan role.
 * Fakhri Afrian - 312410074 - Praktikum 11
 * Session sudah dimulai oleh index.php.
 */
class Auth
{
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    public static function requireLogin()
    {
        if (!self::check()) {
            setFlash('error', 'Silakan login terlebih dahulu.');
            redirect('auth/login');
        }
    }

    public static function requireRole($role)
    {
        self::requireLogin();
        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
