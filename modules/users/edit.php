<?php

use App\Core\Auth;

Auth::requireAdmin();

$baseUrl = $baseUrl ?? '/projek-mrkadafi/projek/ebook-it';
$escape = static fn($value) => htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');

$userId = (int) ($user['id'] ?? 0);
$nama = $escape($user['nama'] ?? '');
$username = $escape($user['username'] ?? '');
$email = $escape($user['email'] ?? '');
$role = $user['role'] ?? 'user';

$admin = Auth::user();
$activeAdminPage = 'users';

if ($userId <= 0) {
    header('Location: ' . $baseUrl . '/admin/users');
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengguna | EBook-IT Admin</title>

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
            color: #343a40;
            font-family: "Segoe UI", Arial, sans-serif;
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
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 20px;
        }

        .content-header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }

        .content-header p {
            margin: 5px 0 0;
            color: #7a838c;
        }

        .breadcrumb-custom {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #8a929a;
            font-size: 12px;
            white-space: nowrap;
        }

        .breadcrumb-custom a {
            color: var(--navy-light);
        }

        .dashboard-card {
            margin-bottom: 20px;
            border-radius: 6px;
            background: #fff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .08);
        }

        .card-header-custom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 18px;
            border-bottom: 1px solid #eee;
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
            border: 1px solid var(--navy);
            background: var(--navy);
            color: #fff;
        }

        .btn-navy:hover {
            border-color: var(--navy-light);
            background: var(--navy-light);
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
            margin-bottom: 7px;
            color: #344054;
            font-size: 13px;
            font-weight: 600;
        }

        .form-control,
        .form-select {
            min-height: 42px;
            border-color: #dce1e6;
            border-radius: 7px;
            font-size: 13px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--navy-light);
            box-shadow: 0 0 0 .2rem rgba(24, 59, 99, .12);
        }

        .input-group-text {
            border-color: #dce1e6;
            background: #f8fafc;
            color: #6c757d;
        }

        .form-text {
            color: #8a929a;
            font-size: 11px;
        }

        .required-mark {
            color: #dc3545;
        }

        .form-section {
            margin-bottom: 25px;
        }

        .form-section-title {
            margin-bottom: 17px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e9edf2;
            color: var(--navy);
            font-size: 14px;
            font-weight: 700;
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

        <div class="content-header">
            <div>
                <h1>Edit Pengguna</h1>
                <p>
                    Perbarui informasi akun dan hak akses pengguna.
                </p>
            </div>

            <nav class="breadcrumb-custom" aria-label="breadcrumb">
                <a href="<?= $baseUrl ?>/admin/dashboard">
                    <i class="bi bi-house-door"></i> Home
                </a>
                <i class="bi bi-chevron-right"></i>
                <a href="<?= $baseUrl ?>/admin/users">Data Pengguna</a>
                <i class="bi bi-chevron-right"></i>
                <span>Edit Pengguna</span>
            </nav>
        </div>

        <section class="dashboard-card">
            <div class="card-header-custom">
                <h5>
                    <i class="bi bi-person-gear me-2"></i>
                    Formulir Edit Pengguna
                </h5>
            </div>

            <div class="card-body-custom">
                <form id="editUserForm" novalidate>
                    <input type="hidden" name="id" value="<?= $userId ?>">
                    <input type="hidden" name="csrf_token"
                        value="<?= $escape($csrfToken ?? '') ?>">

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
                                <input type="text" class="form-control" id="nama" name="nama"
                                    maxlength="100" value="<?= $nama ?>"
                                    placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="col-md-6">
                                <label for="username" class="form-label">
                                    Username <span class="required-mark">*</span>
                                </label>
                                <input type="text" class="form-control" id="username" name="username"
                                    maxlength="50" value="<?= $username ?>"
                                    placeholder="Masukkan username" required>
                                <div class="form-text">
                                    Gunakan huruf, angka, titik, garis bawah, atau tanda hubung.
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="email" class="form-label">
                                    Alamat Email <span class="required-mark">*</span>
                                </label>
                                <input type="email" class="form-control" id="email" name="email"
                                    maxlength="100" value="<?= $email ?>"
                                    placeholder="nama@email.com" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="bi bi-shield-lock me-2"></i>
                            Keamanan Akun
                        </div>

                        <p class="form-text mb-3">
                            Kosongkan kedua kolom password jika tidak ingin mengubah password pengguna.
                        </p>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label">Password Baru</label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="password" name="password"
                                        minlength="8" placeholder="Minimal 8 karakter"
                                        autocomplete="new-password">
                                    <button class="input-group-text password-toggle" type="button"
                                        id="togglePassword" aria-label="Tampilkan password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div class="form-text">Password baru minimal terdiri dari 8 karakter.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">
                                    Konfirmasi Password Baru
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control"
                                        id="password_confirmation" name="password_confirmation"
                                        placeholder="Ulangi password baru"
                                        autocomplete="new-password">
                                    <button class="input-group-text password-toggle" type="button"
                                        id="togglePasswordConfirmation"
                                        aria-label="Tampilkan konfirmasi password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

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
                                <select class="form-select" id="role" name="role" required>
                                    <option value="user" <?= $role === 'user' ? 'selected' : '' ?>>
                                        Pengguna
                                    </option>
                                    <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>
                                        Administrator
                                    </option>
                                </select>
                                <div class="form-text">
                                    Hak akses menentukan menu dan fitur yang dapat digunakan.
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="info-box mb-4">
                        <i class="bi bi-info-circle-fill"></i>
                        <div>
                            <strong>Informasi:</strong>
                            Perubahan password hanya dilakukan jika kedua kolom password diisi.
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="<?= $baseUrl ?>/admin/users" class="btn btn-light border">
                            <i class="bi bi-arrow-left me-1"></i>
                            Kembali
                        </a>

                        <button type="reset" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset
                        </button>

                        <button type="submit" class="btn btn-navy" id="submitButton">
                            <i class="bi bi-save me-1"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </section>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('editUserForm');
            const submitButton = document.getElementById('submitButton');

            const password = document.getElementById('password');
            const confirmation = document.getElementById('password_confirmation');

            function togglePasswordVisibility(buttonId, input) {
                document.getElementById(buttonId).addEventListener('click', function() {
                    const icon = this.querySelector('i');
                    const isPassword = input.type === 'password';

                    input.type = isPassword ? 'text' : 'password';
                    icon.classList.toggle('bi-eye', !isPassword);
                    icon.classList.toggle('bi-eye-slash', isPassword);
                });
            }

            togglePasswordVisibility('togglePassword', password);
            togglePasswordVisibility('togglePasswordConfirmation', confirmation);

            form.addEventListener('submit', async function(event) {
                event.preventDefault();

                if (!form.checkValidity()) {
                    form.reportValidity();
                    return;
                }

                const newPassword = password.value;
                const confirmPassword = confirmation.value;

                if (newPassword || confirmPassword) {
                    if (newPassword.length < 8) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Password terlalu pendek',
                            text: 'Password baru harus terdiri dari minimal 8 karakter.'
                        });
                        password.focus();
                        return;
                    }

                    if (newPassword !== confirmPassword) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Password tidak cocok',
                            text: 'Password baru dan konfirmasi password harus sama.'
                        });
                        confirmation.focus();
                        return;
                    }
                }

                const result = await Swal.fire({
                    icon: 'question',
                    title: 'Simpan perubahan?',
                    text: 'Pastikan informasi pengguna sudah benar.',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Simpan',
                    cancelButtonText: 'Periksa Kembali',
                    confirmButtonColor: '#0d6efd'
                });

                if (!result.isConfirmed) {
                    return;
                }

                submitButton.disabled = true;
                submitButton.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';

                try {
                    const response = await fetch('<?= $baseUrl ?>/admin/users/update', {
                        method: 'POST',
                        body: new FormData(form),
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    const data = await response.json();

                    if (!response.ok || !data.success) {
                        throw new Error(data.message || 'Gagal memperbarui pengguna.');
                    }

                    await Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message || 'Data pengguna berhasil diperbarui.',
                        confirmButtonText: 'OK'
                    });

                    window.location.href = '<?= $baseUrl ?>/admin/users';

                } catch (error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: error.message || 'Terjadi kesalahan saat memperbarui pengguna.'
                    });

                    submitButton.disabled = false;
                    submitButton.innerHTML =
                        '<i class="bi bi-save me-1"></i>Simpan Perubahan';
                }
            });
        });
    </script>

    <?php require __DIR__ . '/../../views/layouts/admin/footer.php'; ?>