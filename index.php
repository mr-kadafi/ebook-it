<?php

declare(strict_types=1);

// Memulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Autoloader
require_once __DIR__ . '/app/Core/Autoload.php';

use App\Core\Router;
use App\Core\Auth;
use App\Controllers\AuthController;
use App\Controllers\BukuController;
use App\Controllers\UserController;
use App\Models\Buku;

$router = new Router();

$authController = new AuthController();
$bukuController = new BukuController();
$userController = new UserController();

// ========================================
// HALAMAN UTAMA
// ========================================

$router->get('/', function () {

    if (Auth::check()) {

        $redirect = Auth::hasRole('admin')
            ? '/projek-mrkadafi/projek/ebook-it/admin/dashboard'
            : '/projek-mrkadafi/projek/ebook-it/katalog';

        header('Location: ' . $redirect);
        exit;
    }

    header('Location: /projek-mrkadafi/projek/ebook-it/login');
    exit;
});

// ========================================
// AUTHENTICATION
// ========================================

$router->get('/login', function () use ($authController) {
    $authController->index();
});

$router->post('/login', function () use ($authController) {
    $authController->login();
});

$router->get('/logout', function () use ($authController) {
    $authController->logout();
});

// ========================================
// DASHBOARD ADMIN
// ========================================

$router->get('/admin/dashboard', function () {
    require __DIR__ . '/modules/dashboard/admin.php';
});

// ========================================
// HALAMAN USER
// ========================================

$router->get('/katalog', function () {
    Auth::requireLogin();

    $bookModel = new Buku();
    $search = is_string($_GET['search'] ?? null)
        ? trim($_GET['search'])
        : '';
    $kategori = is_string($_GET['kategori'] ?? null)
        ? trim($_GET['kategori'])
        : '';
    $limit = 12;
    $totalBooks = $bookModel->countAll($search, $kategori);
    $totalPages = max(1, (int) ceil($totalBooks / $limit));
    $page = is_string($_GET['page'] ?? null)
        ? max(1, (int) $_GET['page'])
        : 1;
    $page = min($page, $totalPages);

    $books = $bookModel->getAll(
        $search,
        $kategori,
        $limit,
        ($page - 1) * $limit
    );
    $categories = $bookModel->getCategories();
    $user = Auth::user();

    require __DIR__ . '/modules/dashboard/user.php';
});

// ================================
// ADMIN - MANAJEMEN BUKU
// ================================

$router->get('/admin/buku', function () use ($bukuController) {
    $bukuController->index();
});

$router->get('/admin/buku/create', function () use ($bukuController) {
    $bukuController->create();
});

$router->post('/admin/buku/store', function () use ($bukuController) {
    $bukuController->store();
});

$router->get('/admin/buku/edit', function () use ($bukuController) {
    $bukuController->edit();
});

$router->post('/admin/buku/update', function () use ($bukuController) {
    $bukuController->update();
});

$router->post('/admin/buku/delete', function () use ($bukuController) {
    $bukuController->destroy();
});

// Data Pengguna
$router->get('/admin/users', function () use ($userController) {
    $userController->index();
});

$router->get('/admin/users/create', function () use ($userController) {
    $userController->create();
});

$router->post('/admin/users/store', function () use ($userController) {
    $userController->store();
});

$router->get('/admin/users/edit', function () use ($userController) {
    $userController->edit();
});

$router->post('/admin/users/update', function () use ($userController) {
    $userController->update();
});

$router->post('/admin/users/delete', function () use ($userController) {
    $userController->destroy();
});
// ========================================
// 404
// ========================================

$router->dispatch();
