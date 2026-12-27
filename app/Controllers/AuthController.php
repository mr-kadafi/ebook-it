<?php

namespace App\Controllers;

use App\Models\User;
use App\Core\Auth;

class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // Menampilkan halaman login
    public function index(): void
    {
        if (Auth::check()) {
            $this->redirectByRole();
        }

        require __DIR__ . '/../../modules/auth/login.php';
    }

    // Memproses login
    public function login(): void
    {
        header('Content-Type: application/json');

        $login = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';
        $csrf = $_POST['csrf_token'] ?? '';

        // Validasi CSRF
        if (
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $csrf)
        ) {
            http_response_code(419);

            echo json_encode([
                'success' => false,
                'message' => 'Sesi keamanan tidak valid. Silakan refresh halaman.'
            ]);
            return;
        }

        // Validasi input
        if ($login === '' || $password === '') {
            http_response_code(422);

            echo json_encode([
                'success' => false,
                'message' => 'Username/email dan password wajib diisi.'
            ]);
            return;
        }

        // Mencari akun
        $user = $this->userModel->findByLogin($login);

        // Memeriksa password
        if (!$user || !password_verify($password, $user['password'])) {
            http_response_code(401);

            echo json_encode([
                'success' => false,
                'message' => 'Username/email atau password salah.'
            ]);
            return;
        }

        // Memastikan role valid
        if (!in_array($user['role'], ['admin', 'user'], true)) {
            http_response_code(403);

            echo json_encode([
                'success' => false,
                'message' => 'Role akun tidak valid.'
            ]);
            return;
        }

        // Mencegah session fixation
        session_regenerate_id(true);

        // Menyimpan data pengguna
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        // Memperbarui token CSRF
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        $redirect = $user['role'] === 'admin'
            ? '/admin/dashboard'
            : '/katalog';

        echo json_encode([
            'success' => true,
            'message' => 'Login berhasil. Selamat datang!',
            'redirect' => $redirect
        ]);
    }

    // Logout
    public function logout(): void
    {
        Auth::logout();

        header('Location: /projek-mrkadafi/projek/ebook-it/login');
        exit;
    }

    // Redirect berdasarkan role
    private function redirectByRole(): void
    {
        if (Auth::hasRole('admin')) {
            header('Location: /projek-mrkadafi/projek/ebook-it/admin/dashboard');
        } else {
            header('Location: /projek-mrkadafi/projek/ebook-it/katalog');
        }

        exit;
    }
}
