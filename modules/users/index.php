<?php

use App\Core\Auth;

Auth::requireAdmin();

$baseUrl = '/projek-mrkadafi/projek/ebook-it';

$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

// Data dari UserController
$users = $users ?? [];
$search = $search ?? '';
$role = $role ?? '';
$total = $total ?? 0;
$page = $page ?? 1;
$totalPages = $totalPages ?? 1;
$limit = $limit ?? 10;
$totalAdmins = $totalAdmins ?? 0;
$totalRegularUsers = $totalRegularUsers ?? 0;
$csrfToken = $csrfToken ?? ($_SESSION['csrf_token'] ?? '');

$admin = Auth::user();
$activeAdminPage = 'users';

// Parameter pagination
$queryParams = [];

if ($search !== '') {
    $queryParams['search'] = $search;
}

if ($role !== '') {
    $queryParams['role'] = $role;
}

$makePageUrl = static function (int $number) use ($baseUrl, $queryParams): string {
    $params = array_merge($queryParams, ['page' => $number]);

    return $baseUrl . '/admin/users?' . http_build_query($params);
};

$firstItem = $total > 0 ? (($page - 1) * $limit) + 1 : 0;
$lastItem = min($page * $limit, $total);

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Pengguna | EBook-IT Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --navy: #10233F;
            --navy-dark: #0A172A;
            --navy-light: #183B63;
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

        /* SUMMARY */

        .summary-card {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #fff;
            padding: 17px 19px;
            border-radius: 7px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .08);
            height: 100%;
        }

        .summary-icon {
            width: 47px;
            height: 47px;
            min-width: 47px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            font-size: 21px;
        }

        .summary-icon.navy {
            color: var(--navy);
            background: #e9eef5;
        }

        .summary-icon.blue {
            color: #0d6efd;
            background: #e8f1ff;
        }

        .summary-icon.green {
            color: #198754;
            background: #e8f5ee;
        }

        .summary-info small {
            display: block;
            color: #818b95;
            font-size: 12px;
            margin-bottom: 3px;
        }

        .summary-info strong {
            display: block;
            color: #343a40;
            font-size: 22px;
            font-weight: 700;
        }

        /* FILTER */

        .user-filter {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(0, 1fr);
            align-items: end;
            gap: 14px;
            padding: 16px;
            margin-bottom: 20px;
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

        .user-filter .form-control,
        .user-filter .form-select,
        .filter-actions .btn {
            min-height: 42px;
        }

        .user-filter .input-group-text {
            min-height: 42px;
            padding: 0 13px;
            border-color: #dce1e6;
            border-right: 0;
            border-radius: 7px 0 0 7px;
        }

        .user-filter .input-group .form-control {
            border-left: 0;
            border-radius: 0 7px 7px 0;
        }

        .user-filter .form-select {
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

        /* BUTTON */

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

        .user-avatar-table {
            width: 37px;
            height: 37px;
            min-width: 37px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #e9eef5;
            color: var(--navy);
            font-size: 15px;
            font-weight: 700;
        }

        .user-name {
            font-weight: 600;
            color: #343a40;
        }

        .user-email {
            color: #818b95;
            font-size: 11px;
            margin-top: 3px;
        }

        .role-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .role-admin {
            background: #e9eef5;
            color: var(--navy);
        }

        .role-user {
            background: #e8f5ee;
            color: #198754;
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

        /* RESPONSIVE */

        @media (max-width: 991.98px) {
            .user-filter {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .filter-actions {
                grid-column: 1 / -1;
                justify-content: flex-end;
            }
        }

        @media (max-width: 767.98px) {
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

            .card-header-custom {
                align-items: flex-start;
            }

            .card-body-custom {
                padding: 14px;
            }
        }

        @media (max-width: 575.98px) {
            .user-filter {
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

            .card-header-custom {
                flex-direction: column;
            }

            .card-header-custom .btn {
                width: 100%;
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

            <h1>Data Pengguna</h1>

            <div class="breadcrumb-custom">
                <a href="<?= $baseUrl ?>/admin/dashboard">
                    <i class="bi bi-house-door"></i> Home
                </a>

                <i class="bi bi-chevron-right"></i>

                <span>Data Pengguna</span>
            </div>

        </div>

        <!-- SUMMARY -->
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-icon navy">
                        <i class="bi bi-people"></i>
                    </div>

                    <div class="summary-info">
                        <small>Total Pengguna</small>
                        <strong><?= number_format((int) $total, 0, ',', '.') ?></strong>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-icon blue">
                        <i class="bi bi-shield-lock"></i>
                    </div>

                    <div class="summary-info">
                        <small>Administrator</small>
                        <strong><?= number_format((int) $totalAdmins, 0, ',', '.') ?></strong>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="summary-card">
                    <div class="summary-icon green">
                        <i class="bi bi-person"></i>
                    </div>

                    <div class="summary-info">
                        <small>Pengguna Biasa</small>
                        <strong><?= number_format((int) $totalRegularUsers, 0, ',', '.') ?></strong>
                    </div>
                </div>
            </div>

        </div>

        <!-- TABLE CARD -->
        <section class="dashboard-card">

            <div class="card-header-custom">

                <h5>
                    <i class="bi bi-people me-2"></i>
                    Daftar Pengguna
                </h5>

                <a href="<?= $baseUrl ?>/admin/users/create"
                    class="btn btn-navy btn-sm px-3">
                    <i class="bi bi-plus-lg me-1"></i>
                    Tambah Pengguna
                </a>

            </div>

            <div class="card-body-custom">

                <!-- FILTER FORM -->
                <form action="<?= $baseUrl ?>/admin/users"
                    method="GET"
                    class="user-filter"
                    data-live-filter
                    data-results="users-results">

                    <div class="filter-field">

                        <label for="user-search" class="filter-label">
                            Pencarian Pengguna
                        </label>

                        <div class="input-group">

                            <span class="input-group-text bg-white" aria-hidden="true">
                                <i class="bi bi-search text-secondary"></i>
                            </span>

                            <input type="search"
                                id="user-search"
                                name="search"
                                class="form-control"
                                placeholder="Nama, username, atau email"
                                value="<?= $escape($search) ?>">

                        </div>

                    </div>

                    <div class="filter-field">

                        <label for="user-role" class="filter-label">
                            Hak Akses
                        </label>

                        <select id="user-role" name="role" class="form-select">

                            <option value="">Semua Hak Akses</option>

                            <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>
                                Administrator
                            </option>

                            <option value="user" <?= $role === 'user' ? 'selected' : '' ?>>
                                Pengguna
                            </option>

                        </select>

                    </div>

                </form>

                <div id="users-results"
                    data-current-page="<?= (int) $page ?>"
                    aria-live="polite">

                    <!-- TABLE INFORMATION -->
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                        <div class="small text-secondary">
                            Menampilkan
                            <strong><?= $firstItem ?>–<?= $lastItem ?></strong>
                            dari
                            <strong><?= $total ?></strong>
                            pengguna
                        </div>

                        <div class="small text-secondary">
                            Maksimal <?= $limit ?> data per halaman
                        </div>

                    </div>

                    <!-- USER TABLE -->
                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 60px;">No.</th>
                                    <th>Nama Pengguna</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th class="text-center">Hak Akses</th>
                                    <th>Tanggal Dibuat</th>
                                    <th class="text-center" style="width: 110px;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (empty($users)): ?>

                                    <tr>
                                        <td colspan="7" class="empty-state">

                                            <i class="bi bi-people"></i>

                                            <p class="mt-3 mb-0">
                                                <?= $search !== '' || $role !== ''
                                                    ? 'Tidak ada pengguna yang cocok dengan pencarian atau filter.'
                                                    : 'Belum ada data pengguna yang tersedia.' ?>
                                            </p>

                                        </td>
                                    </tr>

                                <?php else: ?>

                                    <?php foreach ($users as $index => $user): ?>

                                        <?php
                                        $nama = (string) ($user['nama'] ?? '');
                                        $initial = function_exists('mb_substr')
                                            ? mb_strtoupper(mb_substr($nama, 0, 1, 'UTF-8'), 'UTF-8')
                                            : strtoupper(substr($nama, 0, 1));

                                        $userRole = $user['role'] ?? 'user';
                                        ?>

                                        <tr data-user-id="<?= (int) $user['id'] ?>">

                                            <!-- NOMOR -->
                                            <td class="text-center">
                                                <?= (int) (($page - 1) * $limit + $index + 1) ?>
                                            </td>

                                            <!-- NAMA -->
                                            <td>
                                                <div class="d-flex align-items-center gap-2">

                                                    <div class="user-avatar-table">
                                                        <?= $escape($initial) ?>
                                                    </div>

                                                    <div>
                                                        <div class="user-name">
                                                            <?= $escape($nama) ?>
                                                        </div>
                                                    </div>

                                                </div>
                                            </td>

                                            <!-- USERNAME -->
                                            <td>
                                                <?= $escape($user['username'] ?? '-') ?>
                                            </td>

                                            <!-- EMAIL -->
                                            <td>
                                                <?= $escape($user['email'] ?? '-') ?>
                                            </td>

                                            <!-- ROLE -->
                                            <td class="text-center">

                                                <?php if ($userRole === 'admin'): ?>

                                                    <span class="role-badge role-admin">
                                                        <i class="bi bi-shield-lock me-1"></i>
                                                        Administrator
                                                    </span>

                                                <?php else: ?>

                                                    <span class="role-badge role-user">
                                                        <i class="bi bi-person me-1"></i>
                                                        Pengguna
                                                    </span>

                                                <?php endif; ?>

                                            </td>

                                            <!-- TANGGAL DIBUAT -->
                                            <td>
                                                <?php
                                                $createdAt = $user['created_at'] ?? null;

                                                echo $createdAt
                                                    ? $escape(date('d-m-Y H:i', strtotime($createdAt)))
                                                    : '-';
                                                ?>
                                            </td>

                                            <!-- AKSI -->
                                            <td class="text-center">

                                                <div class="action-buttons justify-content-center">

                                                    <a href="<?= $baseUrl ?>/admin/users/edit?id=<?= (int) $user['id'] ?>"
                                                        class="btn btn-sm btn-warning"
                                                        title="Edit Pengguna"
                                                        aria-label="Edit pengguna <?= $escape($nama) ?>">

                                                        <i class="bi bi-pencil-square"></i>

                                                    </a>

                                                    <button type="button"
                                                        class="btn btn-sm btn-danger delete-user"
                                                        data-id="<?= (int) $user['id'] ?>"
                                                        data-title="<?= $escape($nama) ?>"
                                                        title="Hapus Pengguna"
                                                        aria-label="Hapus pengguna <?= $escape($nama) ?>">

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

                            <nav aria-label="Navigasi halaman pengguna">

                                <ul class="pagination pagination-sm">

                                    <!-- PREVIOUS -->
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

                                    <!-- NEXT -->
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

        // Hapus pengguna menggunakan Fetch API
        document.addEventListener('click', async function(event) {
            const button = event.target.closest('.delete-user');
            if (!button) {
                return;
            }

            const id = button.dataset.id;
            const title = button.dataset.title;

            const confirmation = await Swal.fire({
                title: 'Hapus Pengguna?',
                html: `Apakah Anda yakin ingin menghapus pengguna <strong>${escapeHtml(title)}</strong>?`,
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
                    text: 'Sedang menghapus data pengguna.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => Swal.showLoading()
                });

                const formData = new FormData();

                formData.append('id', id);
                formData.append('csrf_token', CSRF_TOKEN);

                const response = await fetch(
                    BASE_URL + '/admin/users/delete', {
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
                    throw new Error(result.message || 'Gagal menghapus pengguna.');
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
                    text: error.message || 'Terjadi kesalahan saat menghapus pengguna.',
                    confirmButtonColor: '#10233F'
                });

            }

        });

        // Mencegah HTML masuk ke dalam pesan SweetAlert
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

</body>

</html>