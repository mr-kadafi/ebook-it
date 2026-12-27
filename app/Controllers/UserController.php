<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Models\User;
use Throwable;

class UserController
{
    private User $model;

    private string $baseUrl = '/projek-mrkadafi/projek/ebook-it';

    public function __construct()
    {
        $this->model = new User();
    }

    private function authorize(): void
    {
        Auth::requireAdmin();
    }

    private function json(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode($data);
        exit;
    }

    private function verifyCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        $sessionToken = $_SESSION['csrf_token'] ?? '';

        if (
            !$sessionToken ||
            !$token ||
            !hash_equals($sessionToken, $token)
        ) {
            $this->json([
                'success' => false,
                'message' => 'Token keamanan tidak valid. Muat ulang halaman.'
            ], 403);
        }
    }

    private function validate(array $data, bool $passwordRequired = true): array
    {
        $errors = [];

        $nama = trim($data['nama'] ?? '');
        $username = trim($data['username'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $role = $data['role'] ?? '';

        if ($nama === '' || mb_strlen($nama) > 100) {
            $errors[] = 'Nama wajib diisi dan maksimal 100 karakter.';
        }

        if (
            $username === '' ||
            mb_strlen($username) > 50 ||
            !preg_match('/^[a-zA-Z0-9._-]+$/', $username)
        ) {
            $errors[] = 'Username wajib diisi, maksimal 50 karakter, dan hanya boleh menggunakan huruf, angka, titik, garis bawah, atau tanda hubung.';
        }

        if (
            $email === '' ||
            mb_strlen($email) > 100 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $errors[] = 'Alamat email tidak valid.';
        }

        if ($passwordRequired && strlen($password) < 8) {
            $errors[] = 'Password wajib diisi minimal 8 karakter.';
        }

        if (!$passwordRequired && $password !== '' && strlen($password) < 8) {
            $errors[] = 'Password baru minimal 8 karakter.';
        }

        if (!in_array($role, ['admin', 'user'], true)) {
            $errors[] = 'Role pengguna tidak valid.';
        }

        return [
            'errors' => $errors,
            'data' => [
                'nama' => $nama,
                'username' => $username,
                'email' => $email,
                'password' => $password,
                'role' => $role
            ]
        ];
    }

    // Halaman daftar pengguna.
    public function index(): void
    {
        $this->authorize();

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $search = is_string($_GET['search'] ?? null)
            ? trim($_GET['search'])
            : '';
        $role = is_string($_GET['role'] ?? null)
            ? $_GET['role']
            : '';

        if (!in_array($role, ['', 'admin', 'user'], true)) {
            $role = '';
        }

        $limit = 10;
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $total = $this->model->countAll($search, $role);
        $totalPages = max(1, (int) ceil($total / $limit));

        $page = min($page, $totalPages);
        $offset = ($page - 1) * $limit;

        $users = $this->model->getAll(
            $search,
            $role,
            $limit,
            $offset
        );

        $totalAdmins = $this->model->countByRole('admin');
        $totalRegularUsers = $this->model->countByRole('user');

        $csrfToken = $_SESSION['csrf_token'];

        require dirname(__DIR__, 2) . '/modules/users/index.php';
    }

    // Halaman tambah pengguna.
    public function create(): void
    {
        $this->authorize();

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $csrfToken = $_SESSION['csrf_token'];

        require dirname(__DIR__, 2) . '/modules/users/create.php';
    }

    // Proses menyimpan pengguna.
    public function store(): void
    {
        $this->authorize();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json([
                'success' => false,
                'message' => 'Metode permintaan tidak diizinkan.'
            ], 405);
        }

        $this->verifyCsrf();

        $validation = $this->validate($_POST);

        if ($validation['errors']) {
            $this->json([
                'success' => false,
                'message' => implode("\n", $validation['errors'])
            ], 422);
        }

        $data = $validation['data'];

        try {
            if ($this->model->exists($data['username'], $data['email'])) {
                $this->json([
                    'success' => false,
                    'message' => 'Username atau email sudah digunakan.'
                ], 409);
            }

            $this->model->create($data);

            $this->json([
                'success' => true,
                'message' => 'Pengguna berhasil ditambahkan.'
            ]);
        } catch (Throwable $e) {
            $this->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan pengguna.'
            ], 500);
        }
    }

    // Halaman edit pengguna.
    public function edit(): void
    {
        $this->authorize();

        $id = (int) ($_GET['id'] ?? 0);

        if ($id <= 0) {
            http_response_code(400);
            exit('ID pengguna tidak valid.');
        }

        $user = $this->model->findById($id);

        if (!$user) {
            http_response_code(404);
            exit('Pengguna tidak ditemukan.');
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        $csrfToken = $_SESSION['csrf_token'];

        require dirname(__DIR__, 2) . '/modules/users/edit.php';
    }

    // Proses memperbarui pengguna.
    public function update(): void
    {
        $this->authorize();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json([
                'success' => false,
                'message' => 'Metode permintaan tidak diizinkan.'
            ], 405);
        }

        $this->verifyCsrf();

        $id = (int) ($_POST['id'] ?? 0);

        if ($id <= 0) {
            $this->json([
                'success' => false,
                'message' => 'ID pengguna tidak valid.'
            ], 400);
        }

        $user = $this->model->findById($id);

        if (!$user) {
            $this->json([
                'success' => false,
                'message' => 'Pengguna tidak ditemukan.'
            ], 404);
        }

        $validation = $this->validate($_POST, false);

        if ($validation['errors']) {
            $this->json([
                'success' => false,
                'message' => implode("\n", $validation['errors'])
            ], 422);
        }

        $data = $validation['data'];

        // Memastikan konfirmasi password sesuai jika password baru diisi.
        $newPassword = $_POST['password'] ?? '';
        $passwordConfirmation = $_POST['password_confirmation'] ?? '';

        if ($newPassword !== '' && $newPassword !== $passwordConfirmation) {
            $this->json([
                'success' => false,
                'message' => 'Password baru dan konfirmasi password tidak sama.'
            ], 422);
        }

        // Mencegah admin terakhir diturunkan menjadi user.
        if (
            $user['role'] === 'admin' &&
            $data['role'] === 'user' &&
            $this->model->countByRole('admin') <= 1
        ) {
            $this->json([
                'success' => false,
                'message' => 'Tidak dapat mengubah hak akses admin terakhir menjadi user.'
            ], 403);
        }

        // Mencegah admin mengubah role akunnya sendiri.
        $currentUserId = (int) ($_SESSION['user_id'] ?? 0);

        if ($id === $currentUserId && $data['role'] !== 'admin') {
            $this->json([
                'success' => false,
                'message' => 'Anda tidak dapat menurunkan role akun sendiri.'
            ], 403);
        }

        try {
            if ($this->model->exists(
                $data['username'],
                $data['email'],
                $id
            )) {
                $this->json([
                    'success' => false,
                    'message' => 'Username atau email sudah digunakan pengguna lain.'
                ], 409);
            }

            $this->model->update($id, $data);

            $this->json([
                'success' => true,
                'message' => 'Data pengguna berhasil diperbarui.'
            ]);
        } catch (Throwable $e) {
            $this->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memperbarui pengguna.'
            ], 500);
        }
    }

    // Proses menghapus pengguna.
    public function destroy(): void
    {
        $this->authorize();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json([
                'success' => false,
                'message' => 'Metode permintaan tidak diizinkan.'
            ], 405);
        }

        $this->verifyCsrf();

        $id = (int) ($_POST['id'] ?? 0);
        $currentUserId = (int) ($_SESSION['user_id'] ?? 0);

        if ($id <= 0) {
            $this->json([
                'success' => false,
                'message' => 'ID pengguna tidak valid.'
            ], 400);
        }

        if ($id === $currentUserId) {
            $this->json([
                'success' => false,
                'message' => 'Anda tidak dapat menghapus akun yang sedang digunakan.'
            ], 403);
        }

        try {
            $user = $this->model->findById($id);

            if (!$user) {
                $this->json([
                    'success' => false,
                    'message' => 'Pengguna tidak ditemukan.'
                ], 404);
            }

            // Mencegah penghapusan admin terakhir.
            if ($user['role'] === 'admin' && $this->model->countByRole('admin') <= 1) {
                $this->json([
                    'success' => false,
                    'message' => 'Admin terakhir tidak dapat dihapus.'
                ], 403);
            }

            $this->model->delete($id);

            $this->json([
                'success' => true,
                'message' => 'Pengguna berhasil dihapus.'
            ]);
        } catch (Throwable $e) {
            $this->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menghapus pengguna.'
            ], 500);
        }
    }
}
