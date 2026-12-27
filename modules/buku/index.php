<?php

use App\Core\Auth;

Auth::requireAdmin();

$baseUrl = '/projek-mrkadafi/projek/ebook-it';

$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$isSafeDriveUrl = static function ($url): bool {
    if (!is_string($url) || filter_var($url, FILTER_VALIDATE_URL) === false) {
        return false;
    }

    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
    $host = strtolower((string) parse_url($url, PHP_URL_HOST));

    return in_array($scheme, ['http', 'https'], true)
        && in_array($host, ['drive.google.com', 'docs.google.com'], true);
};

$search = $search ?? '';
$kategori = $kategori ?? '';
$books = $books ?? [];
$categories = $categories ?? [];
$totalData = $totalData ?? 0;
$page = $page ?? 1;
$totalPages = $totalPages ?? 1;
$limit = $limit ?? 10;
$csrfToken = $csrfToken ?? ($_SESSION['csrf_token'] ?? '');

$admin = Auth::user();
$activeAdminPage = 'books';

$queryParams = [];
if ($search !== '') {
    $queryParams['search'] = $search;
}
if ($kategori !== '') {
    $queryParams['kategori'] = $kategori;
}

$makePageUrl = static function (int $number) use ($baseUrl, $queryParams): string {
    $params = array_merge($queryParams, ['page' => $number]);
    return $baseUrl . '/admin/buku?' . http_build_query($params);
};

$firstItem = $totalData > 0 ? (($page - 1) * $limit) + 1 : 0;
$lastItem = min($page * $limit, $totalData);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Buku | EBook-IT Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --navy: #10233F;
            --navy-dark: #0A172A;
            --navy-light: #183B63;
            --sidebar-width: 250px;
            --sidebar-mini: 74px;
            --body-bg: #f4f6f9;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--body-bg);
            font-family: "Segoe UI", Arial, sans-serif;
            color: #343a40;
            font-size: 14px;
        }

        a {
            text-decoration: none;
        }

        /* SIDEBAR */

        .main-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--navy-dark);
            z-index: 1050;
            display: flex;
            flex-direction: column;
            transition: width .25s, transform .25s;
        }

        .brand-link {
            height: 57px;
            min-height: 57px;
            display: flex;
            align-items: center;
            padding: 0 18px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            color: #fff;
            overflow: hidden;
            white-space: nowrap;
        }

        .brand-link:hover {
            color: #fff;
        }

        .brand-icon {
            min-width: 38px;
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            background: var(--navy-light);
            border-radius: 8px;
            margin-right: 11px;
        }

        .brand-text {
            font-size: 19px;
            font-weight: 700;
        }

        .sidebar-content {
            flex: 1;
            overflow-y: auto;
            padding: 16px 10px;
        }

        .user-panel {
            display: flex;
            align-items: center;
            padding: 9px 8px 17px;
            margin-bottom: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, .09);
            overflow: hidden;
            white-space: nowrap;
        }

        .user-avatar {
            min-width: 38px;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--navy-light);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            font-weight: 600;
            margin-right: 11px;
        }

        .user-info {
            min-width: 0;
            color: #fff;
        }

        .user-info strong {
            display: block;
            font-size: 13px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-info small {
            color: #aebdce;
            font-size: 11px;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .nav-link-custom {
            display: flex;
            align-items: center;
            min-height: 43px;
            padding: 10px 13px;
            color: #c5d0df;
            border-radius: 5px;
            font-size: 13.5px;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
        }

        .nav-link-custom i {
            min-width: 22px;
            font-size: 17px;
            margin-right: 10px;
            text-align: center;
        }

        .nav-link-custom:hover {
            background: rgba(255, 255, 255, .08);
            color: #fff;
        }

        .nav-link-custom.active {
            background: var(--navy-light);
            color: #fff;
        }

        .sidebar-bottom {
            padding: 12px 10px 15px;
            border-top: 1px solid rgba(255, 255, 255, .09);
        }

        .logout-link {
            color: #e2a3a3;
        }

        .logout-link:hover {
            background: rgba(220, 53, 69, .15);
            color: #ffb4b4;
        }

        /* NAVBAR */

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left .25s;
        }

        body.sidebar-mini .main-sidebar {
            width: var(--sidebar-mini);
        }

        body.sidebar-mini .main-content {
            margin-left: var(--sidebar-mini);
        }

        body.sidebar-mini .brand-text,
        body.sidebar-mini .user-info,
        body.sidebar-mini .nav-link-custom span {
            display: none;
        }

        body.sidebar-mini .brand-link {
            justify-content: center;
            padding: 0;
        }

        body.sidebar-mini .brand-icon {
            margin: 0;
        }

        body.sidebar-mini .user-panel {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
        }

        body.sidebar-mini .user-avatar {
            margin: 0;
        }

        body.sidebar-mini .nav-link-custom {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
        }

        body.sidebar-mini .nav-link-custom i {
            margin: 0;
        }

        .main-header {
            height: 57px;
            min-height: 57px;
            background: #fff;
            border-bottom: 1px solid #dee2e6;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 22px;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-left,
        .navbar-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .sidebar-toggle {
            border: 0;
            background: transparent;
            color: #495057;
            font-size: 21px;
            padding: 5px 7px;
            cursor: pointer;
        }

        .sidebar-toggle:hover {
            color: var(--navy);
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #495057;
        }

        .navbar-user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--navy);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        /* CONTENT */

        .content-wrapper {
            flex: 1;
            padding: 22px 24px;
        }

        .content-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .content-header h1 {
            font-size: 24px;
            font-weight: 600;
            margin: 0;
        }

        .breadcrumb-custom {
            display: flex;
            gap: 8px;
            align-items: center;
            color: #8a929a;
            font-size: 12px;
        }

        .breadcrumb-custom a {
            color: var(--navy-light);
        }

        .dashboard-card {
            background: #fff;
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .08);
            margin-bottom: 20px;
        }

        .card-header-custom {
            padding: 16px 18px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .card-header-custom h5 {
            margin: 0;
            font-size: 15px;
            font-weight: 600;
        }

        .card-body-custom {
            padding: 18px;
        }

        /* FILTER */

        .book-filter {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(0, 1fr);
            align-items: end;
            gap: 14px;
            padding: 16px;
            margin-bottom: 20px !important;
            border: 1px solid #e5eaf0;
            border-radius: 10px;
            background: #f8fafc;
        }

        .filter-field {
            min-width: 0;
        }

        .filter-label {
            display: block;
            margin-bottom: 7px;
            color: #344054;
            font-size: 12px;
            font-weight: 600;
        }

        .book-filter .form-control,
        .book-filter .form-select,
        .filter-actions .btn {
            min-height: 42px;
        }

        .book-filter .input-group-text {
            min-height: 42px;
            padding: 0 13px;
            border-color: #dce1e6;
            border-right: 0;
            border-radius: 7px 0 0 7px;
        }

        .book-filter .input-group .form-control {
            border-left: 0;
            border-radius: 0 7px 7px 0;
        }

        .book-filter .form-select {
            border-radius: 7px;
        }

        .filter-actions {
            display: flex;
            align-items: end;
            gap: 8px;
        }

        .filter-actions .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0 15px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .form-control,
        .form-select {
            min-height: 39px;
            font-size: 13px;
            border-color: #dce1e6;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--navy-light);
            box-shadow: 0 0 0 .2rem rgba(24, 59, 99, .12);
        }

        .btn-navy {
            background: var(--navy);
            color: #fff;
            border: 1px solid var(--navy);
        }

        .btn-navy:hover {
            background: var(--navy-light);
            border-color: var(--navy-light);
            color: #fff;
        }

        .btn-outline-navy {
            border: 1px solid var(--navy);
            color: var(--navy);
        }

        .btn-outline-navy:hover {
            background: var(--navy);
            color: #fff;
        }

        /* TABLE */

        .table {
            font-size: 13px;
            vertical-align: middle;
            margin-bottom: 0;
        }

        .table thead th {
            background: #f6f7f9;
            color: #59636e;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .3px;
            padding: 13px 12px;
            white-space: nowrap;
            border-bottom: 1px solid #e5e8eb;
        }

        .table tbody td {
            padding: 12px;
            border-color: #edf0f2;
        }

        .table tbody tr:nth-child(odd)>* {
            --bs-table-bg-type: #fff;
            background-color: #fff;
        }

        .table tbody tr:nth-child(even)>* {
            --bs-table-bg-type: #f1f5f9;
            background-color: #f1f5f9;
        }

        .table tbody tr:hover>* {
            --bs-table-bg-state: #e5edf6;
            background-color: #e5edf6;
        }

        .book-cover {
            width: 47px;
            height: 62px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #e3e6e9;
            background: #f1f3f5;
        }

        .book-cover-placeholder {
            width: 47px;
            height: 62px;
            border-radius: 4px;
            background: #e9eef5;
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .book-title {
            font-weight: 600;
            color: #343a40;
            max-width: 240px;
        }

        .book-author {
            color: #818b95;
            font-size: 11px;
            margin-top: 4px;
        }

        .category-badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            background: #e9eef5;
            color: var(--navy);
            font-size: 11px;
            white-space: nowrap;
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .action-buttons .btn {
            width: 31px;
            height: 31px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }

        .empty-state {
            text-align: center;
            padding: 45px 15px !important;
            color: #89929b;
        }

        .empty-state i {
            font-size: 40px;
            display: block;
            margin-bottom: 10px;
            color: #aeb9c5;
        }

        /* PAGINATION */

        .pagination {
            margin-bottom: 0;
        }

        .page-link {
            color: var(--navy);
            font-size: 12px;
        }

        .page-item.active .page-link {
            background: var(--navy);
            border-color: var(--navy);
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .45);
            z-index: 1040;
        }

        @media (max-width: 991.98px) {
            .book-filter {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filter-actions {
                grid-column: 1 / -1;
                justify-content: flex-end;
            }
        }

        @media (max-width: 767.98px) {
            .main-sidebar {
                width: var(--sidebar-width);
                transform: translateX(-100%);
            }

            body.sidebar-open .main-sidebar {
                transform: translateX(0);
            }

            .main-content,
            body.sidebar-mini .main-content {
                margin-left: 0;
            }

            body.sidebar-mini .main-sidebar {
                width: var(--sidebar-width);
            }

            body.sidebar-mini .brand-text,
            body.sidebar-mini .user-info,
            body.sidebar-mini .nav-link-custom span {
                display: block;
            }

            body.sidebar-mini .brand-link {
                justify-content: flex-start;
                padding: 0 18px;
            }

            body.sidebar-mini .brand-icon {
                margin-right: 11px;
            }

            body.sidebar-mini .user-panel {
                justify-content: flex-start;
                padding: 9px 8px 17px;
            }

            body.sidebar-mini .user-avatar {
                margin-right: 11px;
            }

            body.sidebar-mini .nav-link-custom {
                justify-content: flex-start;
                padding: 10px 13px;
            }

            body.sidebar-mini .nav-link-custom i {
                margin-right: 10px;
            }

            body.sidebar-open .sidebar-overlay {
                display: block;
            }

            .main-header {
                padding: 0 14px;
            }

            .content-wrapper {
                padding: 17px 14px;
            }

            .content-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 8px;
            }

            .content-header h1 {
                font-size: 21px;
            }

            .navbar-right {
                gap: 8px;
            }

        }

        @media (max-width: 575.98px) {
            .book-filter {
                grid-template-columns: minmax(0, 1fr);
                gap: 12px;
                padding: 14px;
            }

            .filter-actions {
                grid-column: auto;
            }

            .filter-actions .btn {
                flex: 1;
            }
        }
    </style>
    <link href="<?= $baseUrl ?>/assets/css/admin-shell.css?v=4" rel="stylesheet">
    <script src="<?= $baseUrl ?>/assets/js/appearance-init.js"></script>
</head>

<body>

    <?php require __DIR__ . '/../../views/layouts/admin/sidebar.php'; ?>
    <?php require __DIR__ . '/../../views/layouts/admin/header.php'; ?>

    <main class="content-wrapper">

        <!-- PAGE HEADER -->
        <div class="content-header">

            <h1>Data Buku</h1>

            <div class="breadcrumb-custom">
                <a href="<?= $baseUrl ?>/admin/dashboard">
                    <i class="bi bi-house-door"></i> Home
                </a>

                <i class="bi bi-chevron-right"></i>

                <span>Data Buku</span>
            </div>

        </div>

        <!-- TABLE CARD -->
        <section class="dashboard-card">

            <div class="card-header-custom">

                <h5>
                    <i class="bi bi-journal-bookmark me-2"></i>
                    Daftar Koleksi Buku
                </h5>

                <a href="<?= $baseUrl ?>/admin/buku/create"
                    class="btn btn-navy btn-sm px-3">
                    <i class="bi bi-plus-lg me-1"></i>
                    Tambah Buku
                </a>

            </div>

            <div class="card-body-custom">

                <!-- FILTER FORM -->
                <form action="<?= $baseUrl ?>/admin/buku"
                    method="GET"
                    class="book-filter"
                    data-live-filter
                    data-results="books-results">

                    <div class="filter-field">
                        <label for="book-search" class="filter-label">
                            Pencarian Buku
                        </label>

                        <div class="input-group">
                            <span class="input-group-text bg-white" aria-hidden="true">
                                <i class="bi bi-search text-secondary"></i>
                            </span>

                            <input type="search"
                                id="book-search"
                                name="search"
                                class="form-control"
                                placeholder="Judul, ISBN, kategori, atau pengarang"
                                value="<?= $escape($search) ?>">
                        </div>
                    </div>

                    <div class="filter-field">
                        <label for="book-category" class="filter-label">
                            Kategori
                        </label>

                        <select id="book-category" name="kategori" class="form-select">
                            <option value="">Semua Kategori</option>

                            <?php foreach ($categories as $item): ?>
                                <option
                                    value="<?= $escape($item) ?>"
                                    <?= $kategori === $item ? 'selected' : '' ?>>
                                    <?= $escape($item) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                </form>

                <div id="books-results"
                    data-current-page="<?= (int) $page ?>"
                    aria-live="polite">

                    <!-- TABLE INFORMATION -->
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                        <div class="small text-secondary">
                            Menampilkan
                            <strong><?= $firstItem ?>–<?= $lastItem ?></strong>
                            dari
                            <strong><?= $totalData ?></strong>
                            buku
                        </div>

                        <div class="small text-secondary">
                            Maksimal <?= $limit ?> data per halaman
                        </div>

                    </div>

                    <!-- BOOK TABLE -->
                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 60px;">No.</th>
                                    <th class="text-center" style="width: 100px;">Cover</th>
                                    <th>ISBN</th>
                                    <th>Judul</th>
                                    <th>Kategori</th>
                                    <th>Pengarang</th>
                                    <th>Penerbit</th>
                                    <th>Ukuran Halaman</th>
                                    <th>Edisi/Cetakan</th>
                                    <th>Tahun Terbit</th>
                                    <th class="text-center" style="width: 130px;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (empty($books)): ?>
                                    <tr>
                                        <td colspan="11" class="text-center py-5">
                                            <i class="bi bi-book display-5 text-secondary"></i>
                                            <p class="mt-3 mb-0 text-muted">
                                                <?= $search !== '' || $kategori !== ''
                                                    ? 'Tidak ada buku yang cocok dengan pencarian atau filter.'
                                                    : 'Belum ada data buku yang tersedia.' ?>
                                            </p>
                                        </td>
                                    </tr>
                                <?php else: ?>

                                    <?php foreach ($books as $index => $book): ?>
                                        <tr>
                                            <!-- Nomor -->
                                            <td class="text-center">
                                                <?= (int) (($page - 1) * $limit + $index + 1) ?>
                                            </td>

                                            <!-- Cover -->
                                            <td class="text-center">
                                                <?php if (!empty($book['cover'])): ?>
                                                    <img
                                                        src="<?= $baseUrl . '/' . $escape($book['cover']) ?>"
                                                        alt="Cover <?= $escape($book['judul']) ?>"
                                                        class="book-cover"
                                                        style="width: 55px; height: 75px; object-fit: cover; border-radius: 6px;">
                                                <?php else: ?>
                                                    <div
                                                        class="d-flex align-items-center justify-content-center bg-light text-secondary mx-auto"
                                                        style="width: 55px; height: 75px; border-radius: 6px;">
                                                        <i class="bi bi-book fs-3"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </td>

                                            <!-- ISBN -->
                                            <td>
                                                <?= $escape(($book['isbn'] ?? '') !== '' ? $book['isbn'] : '-') ?>
                                            </td>

                                            <!-- Judul -->
                                            <td>
                                                <strong><?= $escape($book['judul']) ?></strong>
                                            </td>

                                            <!-- Kategori -->
                                            <td>
                                                <?= $escape($book['kategori']) ?>
                                            </td>

                                            <!-- Pengarang -->
                                            <td>
                                                <?= $escape($book['pengarang']) ?>
                                            </td>

                                            <!-- Penerbit -->
                                            <td>
                                                <?= $escape($book['penerbit']) ?>
                                            </td>

                                            <!-- Ukuran Halaman -->
                                            <td>
                                                <?= $escape($book['ukuran_halaman']) ?>
                                            </td>

                                            <!-- Edisi/Cetakan -->
                                            <td>
                                                <?= $escape($book['edisi_cetakan']) ?>
                                            </td>

                                            <!-- Tahun Terbit -->
                                            <td class="text-center">
                                                <?= $escape($book['tahun_terbit']) ?>
                                            </td>

                                            <!-- Aksi -->
                                            <td class="text-center">
                                                <div class="action-buttons justify-content-center">
                                                    <?php if ($isSafeDriveUrl($book['link_drive'] ?? null)): ?>
                                                        <a
                                                            href="<?= $escape($book['link_drive']) ?>"
                                                            class="btn btn-sm btn-outline-navy"
                                                            target="_blank"
                                                            rel="noopener noreferrer"
                                                            title="Buka Buku"
                                                            aria-label="Buka buku <?= $escape($book['judul']) ?>">
                                                            <i class="bi bi-book-half"></i>
                                                        </a>
                                                    <?php else: ?>
                                                        <button
                                                            type="button"
                                                            class="btn btn-sm btn-outline-navy"
                                                            title="Link Google Drive tidak tersedia"
                                                            aria-label="Link Google Drive tidak tersedia"
                                                            disabled>
                                                            <i class="bi bi-book-half"></i>
                                                        </button>
                                                    <?php endif; ?>

                                                    <a
                                                        href="<?= $baseUrl ?>/admin/buku/edit?id=<?= (int) $book['id'] ?>"
                                                        class="btn btn-sm btn-warning"
                                                        title="Edit Buku">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>

                                                    <button
                                                        type="button"
                                                        class="btn btn-sm btn-danger delete-book"
                                                        data-id="<?= (int) $book['id'] ?>"
                                                        data-title="<?= $escape($book['judul']) ?>"
                                                        title="Hapus Buku">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>

                                <?php endif; ?>
                            </tbody>

                        </table>

                    </div>

                    <!-- PAGINATION -->
                    <?php if ($totalPages > 1): ?>

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

                            <div class="small text-secondary">
                                Halaman <?= $page ?> dari <?= $totalPages ?>
                            </div>

                            <nav aria-label="Navigasi halaman buku">

                                <ul class="pagination pagination-sm">

                                    <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">

                                        <a class="page-link"
                                            href="<?= $makePageUrl(max(1, $page - 1)) ?>">
                                            <i class="bi bi-chevron-left"></i>
                                        </a>

                                    </li>

                                    <?php
                                    $startPage = max(1, $page - 2);
                                    $endPage = min($totalPages, $page + 2);
                                    ?>

                                    <?php for ($i = $startPage; $i <= $endPage; $i++): ?>

                                        <li class="page-item <?= $page === $i ? 'active' : '' ?>">

                                            <a class="page-link"
                                                href="<?= $makePageUrl($i) ?>">
                                                <?= $i ?>
                                            </a>

                                        </li>

                                    <?php endfor; ?>

                                    <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">

                                        <a class="page-link"
                                            href="<?= $makePageUrl(min($totalPages, $page + 1)) ?>">
                                            <i class="bi bi-chevron-right"></i>
                                        </a>

                                    </li>

                                </ul>

                            </nav>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

        </section>

    </main>

    <script>
        const BASE_URL = <?= json_encode($baseUrl) ?>;
        const CSRF_TOKEN = <?= json_encode($csrfToken) ?>;

        // Hapus buku menggunakan Fetch API
        document.addEventListener('click', async function(event) {
            const button = event.target.closest('.delete-book');
            if (!button) {
                return;
            }

            const id = button.dataset.id;
            const title = button.dataset.title;

            const confirmation = await Swal.fire({
                title: 'Hapus Buku?',
                html: `Apakah Anda yakin ingin menghapus buku <strong>${escapeHtml(title)}</strong>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                reverseButtons: true
            });

            if (!confirmation.isConfirmed) {
                return;
            }

            try {
                Swal.fire({
                    title: 'Memproses...',
                    text: 'Sedang menghapus data buku.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => Swal.showLoading()
                });

                const formData = new FormData();
                formData.append('id', id);
                formData.append('csrf_token', CSRF_TOKEN);

                const response = await fetch(
                    BASE_URL + '/admin/buku/delete', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        credentials: 'same-origin'
                    }
                );

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Gagal menghapus buku.');
                }

                await Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: result.message,
                    confirmButtonColor: '#10233F'
                });

                await window.refreshAdminTable();

            } catch (error) {

                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: error.message,
                    confirmButtonColor: '#10233F'
                });

            }

        });

        function escapeHtml(value) {
            return String(value).replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);
        }
    </script>
    <?php require __DIR__ . '/../../views/layouts/admin/footer.php'; ?>