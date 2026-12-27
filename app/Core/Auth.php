<?php

namespace App\Core;

class Auth
{
    // Memeriksa apakah pengguna sudah login
    public static function check(): bool
    {
        return isset($_SESSION['user_id']);
    }

    // Mengambil data pengguna dari session
    public static function user(): ?array
    {
        if (!self::check()) {
            return null;
        }

        return [
            'id' => $_SESSION['user_id'],
            'nama' => $_SESSION['nama'],
            'username' => $_SESSION['username'],
            'email' => $_SESSION['email'],
            'role' => $_SESSION['role']
        ];
    }

    // Memeriksa role pengguna
    public static function hasRole(string $role): bool
    {
        return self::check()
            && $_SESSION['role'] === $role;
    }

    // Wajib login
    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: /projek-mrkadafi/projek/ebook-it/login');
            exit;
        }
    }

    // Khusus admin
    public static function requireAdmin(): void
    {
        self::requireLogin();

        if (!self::hasRole('admin')) {
            http_response_code(403);
            exit('403 - Anda tidak memiliki akses administrator.');
        }
    }

    // Khusus user
    public static function requireUser(): void
    {
        self::requireLogin();

        if (!self::hasRole('user')) {
            http_response_code(403);
            exit('403 - Anda tidak memiliki akses pengguna.');
        }
    }

    // Menghapus session login
    public static function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }
}
