<?php

use App\Core\Auth;
use App\Models\Buku;
use App\Models\User;

Auth::requireAdmin();

$bukuModel = new Buku();
$userModel = new User();

$totalBooks = $bukuModel->countAll();
$totalCategories = $bukuModel->countCategories();
$totalUsers = $userModel->countAll();
$totalAdmins = $userModel->countByRole('admin');
$totalRegularUsers = $userModel->countByRole('user');

$admin = Auth::user();
$namaAdmin = htmlspecialchars($admin['nama'] ?? 'Administrator', ENT_QUOTES, 'UTF-8');
$baseUrl = '/projek-mrkadafi/projek/ebook-it';
$activeAdminPage = 'dashboard';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | EBook-IT Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --navy: #10233F;
            --navy-dark: #0A172A;
            --navy-light: #183B63;
            --primary: #1B365D;
            --sidebar-width: 250px;
            --sidebar-mini: 74px;
            --body-bg: #f4f6f9;
            --text-color: #343a40;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--body-bg);
            font-family: "Source Sans 3", "Segoe UI", Arial, sans-serif;
            color: var(--text-color);
            font-size: 14px;
            overflow-x: hidden;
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
            transition: width .25s ease, transform .25s ease;
            box-shadow: 2px 0 8px rgba(0, 0, 0, .08);
        }

        .brand-link {
            height: 57px;
            min-height: 57px;
            display: flex;
            align-items: center;
            padding: 0 18px;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
            color: white;
            white-space: nowrap;
            overflow: hidden;
        }

        .brand-link:hover {
            color: white;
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
            letter-spacing: .3px;
        }

        .sidebar-content {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 16px 10px;
        }

        .user-panel {
            display: flex;
            align-items: center;
            padding: 9px 8px 17px;
            margin-bottom: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, .09);
            white-space: nowrap;
            overflow: hidden;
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

        .nav-item-custom {
            position: relative;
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
            transition: background .2s, color .2s;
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
            box-shadow: 0 3px 7px rgba(0, 0, 0, .15);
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

        /* SIDEBAR MINI */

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

        /* NAVBAR */

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left .25s ease;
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
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .sidebar-toggle:hover {
            color: var(--navy);
        }

        .navbar-title {
            font-size: 14px;
            color: #555;
            font-weight: 500;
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
            color: #343a40;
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

        .welcome-panel {
            background: linear-gradient(110deg, #10233F, #183B63);
            border-radius: 7px;
            color: #fff;
            padding: 25px 28px;
            margin-bottom: 22px;
            position: relative;
            overflow: hidden;
        }

        .welcome-panel h2 {
            font-size: 21px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .welcome-panel p {
            color: #d4deea;
            font-size: 13px;
            margin: 0;
        }

        .welcome-panel .welcome-icon {
            position: absolute;
            right: 35px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 85px;
            color: rgba(255, 255, 255, .10);
        }

        /* INFO BOX */

        .info-box {
            min-height: 105px;
            background: #fff;
            border-radius: 6px;
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .08);
            overflow: hidden;
        }

        .info-box-icon {
            width: 90px;
            min-width: 90px;
            height: 105px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: white;
        }

        .icon-navy {
            background: #10233F;
        }

        .icon-blue {
            background: #27496d;
        }

        .icon-gray {
            background: #596a7d;
        }

        .icon-dark {
            background: #34445a;
        }

        .info-box-content {
            padding: 12px 16px;
        }

        .info-box-text {
            display: block;
            font-size: 13px;
            color: #6c757d;
            margin-bottom: 4px;
        }

        .info-box-number {
            display: block;
            font-size: 25px;
            font-weight: 700;
            color: #343a40;
        }

        /* CARDS */

        .dashboard-card {
            background: #fff;
            border-radius: 6px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .08);
            margin-bottom: 20px;
        }

        .card-header-custom {
            padding: 15px 18px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-header-custom h5 {
            margin: 0;
            font-size: 15px;
            font-weight: 600;
            color: #343a40;
        }

        .card-body-custom {
            padding: 18px;
        }

        .information-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 11px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .information-row:last-child {
            border-bottom: 0;
        }

        .information-row span {
            color: #7a838c;
        }

        .information-row strong {
            color: #343a40;
            font-weight: 600;
            text-align: right;
        }

        .quick-action {
            display: flex;
            align-items: center;
            padding: 13px 12px;
            border: 1px solid #e9ecef;
            border-radius: 5px;
            margin-bottom: 10px;
            color: #343a40;
            transition: .2s;
        }

        .quick-action:last-child {
            margin-bottom: 0;
        }

        .quick-action:hover {
            background: #f7f9fc;
            border-color: #b7c5d6;
            color: var(--navy);
        }

        .quick-action-icon {
            width: 38px;
            height: 38px;
            border-radius: 5px;
            background: #e9eef5;
            color: var(--navy);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            margin-right: 12px;
        }

        .quick-action strong {
            display: block;
            font-size: 13px;
        }

        .quick-action small {
            color: #8a929a;
            font-size: 11px;
        }

        /* MOBILE */

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .45);
            z-index: 1040;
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

            .welcome-panel {
                padding: 22px 20px;
            }

            .welcome-panel .welcome-icon {
                right: 12px;
                font-size: 65px;
            }

            .navbar-title {
                display: none;
            }

            .navbar-right {
                gap: 8px;
            }
        }
    </style>
    <link href="<?= $baseUrl ?>/assets/css/admin-shell.css?v=4" rel="stylesheet">
    <script src="<?= $baseUrl ?>/assets/js/appearance-init.js"></script>
</head>

<body>

    <?php require __DIR__ . '/../../views/layouts/admin/sidebar.php'; ?>
    <?php require __DIR__ . '/../../views/layouts/admin/header.php'; ?>

    <!-- PAGE CONTENT -->
    <main class="content-wrapper">

        <div class="content-header">
            <h1>Dashboard</h1>

            <div class="breadcrumb-custom">
                <a href="<?= $baseUrl ?>/admin/dashboard">
                    <i class="bi bi-house-door"></i> Home
                </a>
                <i class="bi bi-chevron-right"></i>
                <span>Dashboard</span>
            </div>
        </div>

        <!-- WELCOME -->
        <section class="welcome-panel">
            <div class="position-relative" style="z-index:1;">
                <h2>Selamat Datang, <?= $namaAdmin ?>!</h2>
                <p>
                    Selamat bekerja di panel administrator EBook-IT.
                    Kelola koleksi buku dan pengguna dengan mudah.
                </p>
            </div>

            <i class="bi bi-journal-bookmark-fill welcome-icon"></i>
        </section>

        <!-- STATISTICS -->
        <div class="row">

            <div class="col-12 col-sm-6 col-xl">
                <div class="info-box">
                    <div class="info-box-icon icon-navy">
                        <i class="bi bi-book"></i>
                    </div>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Buku</span>
                        <span class="info-box-number"><?= $totalBooks ?></span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl">
                <div class="info-box">
                    <div class="info-box-icon icon-gray">
                        <i class="bi bi-tags"></i>
                    </div>
                    <div class="info-box-content">
                        <span class="info-box-text">Kategori Buku</span>
                        <span class="info-box-number"><?= $totalCategories ?></span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl">
                <div class="info-box">
                    <div class="info-box-icon icon-blue">
                        <i class="bi bi-people"></i>
                    </div>
                    <div class="info-box-content">
                        <span class="info-box-text">Total Pengguna</span>
                        <span class="info-box-number"><?= $totalUsers ?></span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl">
                <div class="info-box">
                    <div class="info-box-icon icon-dark">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div class="info-box-content">
                        <span class="info-box-text">Administrator</span>
                        <span class="info-box-number"><?= $totalAdmins ?></span>
                    </div>
                </div>
            </div>

            <div class="col-12 col-sm-6 col-xl">
                <div class="info-box">
                    <div class="info-box-icon icon-navy">
                        <i class="bi bi-person"></i>
                    </div>
                    <div class="info-box-content">
                        <span class="info-box-text">Pengguna Biasa</span>
                        <span class="info-box-number"><?= $totalRegularUsers ?></span>
                    </div>
                </div>
            </div>

        </div>

        <!-- INFORMATION AND QUICK ACTION -->
        <div class="row">

            <div class="col-lg-7">

                <section class="dashboard-card">

                    <div class="card-header-custom">
                        <h5>
                            <i class="bi bi-info-circle me-2"></i>
                            Informasi Aplikasi
                        </h5>
                    </div>

                    <div class="card-body-custom">

                        <p class="text-secondary mb-3">
                            <strong>EBook-IT</strong> merupakan platform
                            katalog buku digital yang berfokus pada bidang
                            Information Technology. Platform ini menyediakan
                            referensi teknologi untuk mahasiswa, pelajar,
                            dan praktisi IT.
                        </p>

                        <div class="information-row">
                            <span>Nama Aplikasi</span>
                            <strong>EBook-IT</strong>
                        </div>

                        <div class="information-row">
                            <span>Jenis Aplikasi</span>
                            <strong>Katalog Buku Digital</strong>
                        </div>

                        <div class="information-row">
                            <span>Hak Akses</span>
                            <strong>Administrator</strong>
                        </div>

                        <div class="information-row">
                            <span>Versi Aplikasi</span>
                            <strong>1.0.0</strong>
                        </div>

                    </div>

                </section>

            </div>

            <div class="col-lg-5">

                <section class="dashboard-card">

                    <div class="card-header-custom">
                        <h5>
                            <i class="bi bi-lightning-charge me-2"></i>
                            Akses Cepat
                        </h5>
                    </div>

                    <div class="card-body-custom">

                        <a href="<?= $baseUrl ?>/admin/buku"
                            class="quick-action">
                            <div class="quick-action-icon">
                                <i class="bi bi-plus-lg"></i>
                            </div>
                            <div>
                                <strong>Tambah Buku</strong>
                                <small>Tambahkan koleksi buku IT</small>
                            </div>
                        </a>

                        <a href="<?= $baseUrl ?>/admin/users"
                            class="quick-action">
                            <div class="quick-action-icon">
                                <i class="bi bi-person-plus"></i>
                            </div>
                            <div>
                                <strong>Kelola Pengguna</strong>
                                <small>Kelola akun pengguna aplikasi</small>
                            </div>
                        </a>

                        <a href="<?= $baseUrl ?>/katalog"
                            class="quick-action">
                            <div class="quick-action-icon">
                                <i class="bi bi-eye"></i>
                            </div>
                            <div>
                                <strong>Lihat Katalog</strong>
                                <small>Pratinjau halaman katalog buku</small>
                            </div>
                        </a>

                    </div>

                </section>

            </div>

        </div>

    </main>

    <?php require __DIR__ . '/../../views/layouts/admin/footer.php'; ?>