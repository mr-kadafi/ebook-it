<?php

use App\Core\Auth;

Auth::requireAdmin();

$baseUrl = '/projek-mrkadafi/projek/ebook-it';

$escape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};

$csrfToken = $csrfToken ?? ($_SESSION['csrf_token'] ?? '');
$admin = Auth::user();
$activeAdminPage = 'users';

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Pengguna | EBook-IT Admin</title>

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
            padding: 22px;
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

        .form-label {
            color: #344054;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .form-control,
        .form-select {
            min-height: 42px;
            font-size: 13px;
            border-color: #dce1e6;
            border-radius: 7px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--navy-light);
            box-shadow: 0 0 0 .2rem rgba(24, 59, 99, .12);
        }

        .input-group-text {
            background: #f8fafc;
            border-color: #dce1e6;
            color: #6c757d;
        }

        .form-text {
            font-size: 11px;
            color: #8a929a;
        }

        .required-mark {
            color: #dc3545;
        }

        .form-section-title {
            color: var(--navy);
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 17px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e9edf2;
        }

        .form-section {
            margin-bottom: 25px;
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 24px;
            padding: 16px;
            border: 1px solid #e7eaf0;
            border-radius: 12px;
            background: #fff;
        }

        .form-actions .btn {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            padding-right: 18px;
            padding-left: 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .password-toggle {
            cursor: pointer;
        }

        .info-box {
            display: flex;
            gap: 12px;
            padding: 14px 16px;
            border: 1px solid #dce7f3;
            border-radius: 8px;
            background: #f5f8fc;
            color: #526274;
            font-size: 12px;
            line-height: 1.6;
        }

        .info-box i {
            color: var(--navy-light);
            font-size: 19px;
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

            .card-body-custom {
                padding: 17px;
            }
        }

        @media (max-width: 575.98px) {
            .form-actions {
                flex-direction: column;
                padding: 12px;
            }

            .form-actions .btn {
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

            <h1>Tambah Pengguna</h1>

            <div class="breadcrumb-custom">

                <a href="<?= $baseUrl ?>/admin/dashboard">
                    <i class="bi bi-house-door"></i> Home
                </a>

                <i class="bi bi-chevron-right"></i>

                <a href="<?= $baseUrl ?>/admin/users">
                    Data Pengguna
                </a>

                <i class="bi bi-chevron-right"></i>

                <span>Tambah Pengguna</span>

            </div>

        </div>

        <!-- FORM CARD -->
        <section class="dashboard-card">

            <div class="card-header-custom">

                <h5>
                    <i class="bi bi-person-plus me-2"></i>
                    Formulir Pengguna Baru
                </h5>

            </div>

            <div class="card-body-custom">

                <form id="userForm" autocomplete="off">

                    <input type="hidden"
                        name="csrf_token"
                        value="<?= $escape($csrfToken) ?>">

                    <!-- INFORMASI PENGGUNA -->
                    <div class="form-section">

                        <div class="form-section-title">
                            <i class="bi bi-person-vcard me-2"></i>
                            Informasi Pengguna
                        </div>

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label for="nama" class="form-label">
                                    Nama Lengkap <span class="required-mark">*</span>
                                </label>

                                <input type="text"
                                    class="form-control"
                                    id="nama"
                                    name="nama"
                                    maxlength="100"
                                    placeholder="Masukkan nama lengkap"
                                    required>

                            </div>

                            <div class="col-md-6">

                                <label for="username" class="form-label">
                                    Username <span class="required-mark">*</span>
                                </label>

                                <input type="text"
                                    class="form-control"
                                    id="username"
                                    name="username"
                                    maxlength="50"
                                    placeholder="Contoh: pengguna123"
                                    pattern="[a-zA-Z0-9._-]+"
                                    required>

                                <div class="form-text">
                                    Gunakan huruf, angka, titik, garis bawah, atau tanda hubung.
                                </div>

                            </div>

                            <div class="col-md-12">

                                <label for="email" class="form-label">
                                    Alamat Email <span class="required-mark">*</span>
                                </label>

                                <input type="email"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                    maxlength="100"
                                    placeholder="nama@email.com"
                                    required>

                            </div>

                        </div>

                    </div>

                    <!-- KEAMANAN AKUN -->
                    <div class="form-section">

                        <div class="form-section-title">
                            <i class="bi bi-shield-lock me-2"></i>
                            Keamanan Akun
                        </div>

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label for="password" class="form-label">
                                    Password <span class="required-mark">*</span>
                                </label>

                                <div class="input-group">

                                    <input type="password"
                                        class="form-control"
                                        id="password"
                                        name="password"
                                        minlength="8"
                                        placeholder="Minimal 8 karakter"
                                        autocomplete="new-password"
                                        required>

                                    <span class="input-group-text password-toggle"
                                        id="togglePassword"
                                        title="Tampilkan password">

                                        <i class="bi bi-eye"></i>

                                    </span>

                                </div>

                                <div class="form-text">
                                    Password minimal terdiri dari 8 karakter.
                                </div>

                            </div>

                            <div class="col-md-6">

                                <label for="password_confirmation" class="form-label">
                                    Konfirmasi Password <span class="required-mark">*</span>
                                </label>

                                <div class="input-group">

                                    <input type="password"
                                        class="form-control"
                                        id="password_confirmation"
                                        name="password_confirmation"
                                        minlength="8"
                                        placeholder="Ulangi password"
                                        autocomplete="new-password"
                                        required>

                                    <span class="input-group-text password-toggle"
                                        id="togglePasswordConfirmation"
                                        title="Tampilkan password">

                                        <i class="bi bi-eye"></i>

                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- HAK AKSES -->
                    <div class="form-section">

                        <div class="form-section-title">
                            <i class="bi bi-person-gear me-2"></i>
                            Pengaturan Hak Akses
                        </div>

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label for="role" class="form-label">
                                    Role Pengguna <span class="required-mark">*</span>
                                </label>

                                <select class="form-select"
                                    id="role"
                                    name="role"
                                    required>

                                    <option value="user" selected>
                                        Pengguna
                                    </option>

                                    <option value="admin">
                                        Administrator
                                    </option>

                                </select>

                                <div class="form-text">
                                    Hak akses menentukan menu dan fitur yang dapat digunakan.
                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- INFORMATION -->
                    <div class="info-box mb-4">

                        <i class="bi bi-info-circle-fill"></i>

                        <div>
                            <strong>Informasi:</strong>
                            Akun pengguna baru akan disimpan ke database EBook-IT.
                            Pastikan data yang dimasukkan sudah benar sebelum menyimpan.
                            Password akan disimpan dalam bentuk hash untuk menjaga keamanan akun.
                        </div>

                    </div>

                    <!-- FORM ACTIONS -->
                    <div class="form-actions">

                        <a href="<?= $baseUrl ?>/admin/users"
                            class="btn btn-light border">

                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali

                        </a>

                        <button type="reset"
                            class="btn btn-outline-secondary">

                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset

                        </button>

                        <button type="submit"
                            class="btn btn-navy"
                            id="submitButton">

                            <i class="bi bi-save me-1"></i>
                            Simpan Pengguna

                        </button>

                    </div>

                </form>

            </div>

        </section>

    </main>

    <script>
        const BASE_URL = <?= json_encode($baseUrl) ?>;

        const userForm = document.getElementById('userForm');
        const submitButton = document.getElementById('submitButton');

        // Toggle password
        function setupPasswordToggle(inputId, toggleId) {

            const input = document.getElementById(inputId);
            const toggle = document.getElementById(toggleId);

            toggle.addEventListener('click', function() {

                const isPassword = input.type === 'password';

                input.type = isPassword ? 'text' : 'password';

                this.innerHTML = isPassword ?
                    '<i class="bi bi-eye-slash"></i>' :
                    '<i class="bi bi-eye"></i>';

            });

        }

        setupPasswordToggle('password', 'togglePassword');
        setupPasswordToggle('password_confirmation', 'togglePasswordConfirmation');

        // Validasi konfirmasi password
        document.getElementById('password_confirmation')
            .addEventListener('input', function() {

                const password = document.getElementById('password').value;

                if (this.value !== password) {
                    this.setCustomValidity('Konfirmasi password tidak sama.');
                } else {
                    this.setCustomValidity('');
                }

            });

        document.getElementById('password')
            .addEventListener('input', function() {

                const confirmation = document.getElementById('password_confirmation');

                if (confirmation.value !== this.value) {
                    confirmation.setCustomValidity('Konfirmasi password tidak sama.');
                } else {
                    confirmation.setCustomValidity('');
                }

            });

        // Simpan pengguna menggunakan Fetch API
        userForm.addEventListener('submit', async function(event) {

            event.preventDefault();

            const password = document.getElementById('password').value;
            const confirmation = document.getElementById('password_confirmation').value;

            if (password !== confirmation) {

                Swal.fire({
                    icon: 'warning',
                    title: 'Password Tidak Cocok',
                    text: 'Password dan konfirmasi password harus sama.',
                    confirmButtonColor: '#10233F'
                });

                return;
            }

            const result = await Swal.fire({
                title: 'Simpan Pengguna?',
                text: 'Pastikan seluruh informasi pengguna sudah benar.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10233F',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Simpan',
                cancelButtonText: 'Periksa Kembali',
                reverseButtons: true
            });

            if (!result.isConfirmed) {
                return;
            }

            try {

                submitButton.disabled = true;

                Swal.fire({
                    title: 'Memproses...',
                    text: 'Sedang menyimpan data pengguna.',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    didOpen: () => Swal.showLoading()
                });

                const formData = new FormData(userForm);

                const response = await fetch(
                    BASE_URL + '/admin/users/store', {
                        method: 'POST',
                        body: formData,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        credentials: 'same-origin'
                    }
                );

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Gagal menyimpan pengguna.');
                }

                await Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: data.message || 'Pengguna berhasil ditambahkan.',
                    confirmButtonColor: '#10233F'
                });

                window.location.href = BASE_URL + '/admin/users';

            } catch (error) {

                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: error.message || 'Terjadi kesalahan saat menyimpan data.',
                    confirmButtonColor: '#10233F'
                });

            } finally {

                submitButton.disabled = false;

            }

        });
    </script>

    <?php require __DIR__ . '/../../views/layouts/admin/footer.php'; ?>

</body>

</html>