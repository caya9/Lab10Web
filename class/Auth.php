<?php

class Auth
{
    // Memeriksa apakah pengguna sudah login
    public static function check()
    {
        return isset($_SESSION["user"]);
    }

    // Mengambil data pengguna
    public static function user()
    {
        return $_SESSION["user"] ?? null;
    }

    // Membatasi halaman untuk pengguna yang sudah login
    public static function requireLogin()
    {
        if (!self::check()) {
            header("Location: " . BASE_URL . "/auth/login");
            exit;
        }
    }

    // Membatasi halaman berdasarkan role
    public static function requireRole($role)
    {
        self::requireLogin();

        if (($_SESSION["user"]["role"] ?? "") !== $role) {
            http_response_code(403);
            exit("403 - Anda tidak memiliki hak akses.");
        }
    }
}
?>