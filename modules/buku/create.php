<?php

use App\Core\Auth;

Auth::requireAdmin();

$baseUrl = '/projek-mrkadafi/projek/ebook-it';
$escape = static fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$admin = Auth::user();
$activeAdminPage = 'books';

$categories = $categories ?? [];

$defaultCategories = [
    'Programming',
    'Networking',
    'Database',
    'Cyber Security',
    'Computer Hardware',
    'Web Development',
    'Artificial Intelligence',
    'Operating Systems',
    'Software Engineering',
    'Data Science',
    'Cloud Computing',
    'IT Support & Helpdesk'
];

$categories = array_values(array_unique(array_merge(
    $defaultCategories,
    $categories
)));

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku | EBook-IT</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --navy: #10233F;
            --navy-dark: #0A172A;
            --navy-light: #183B63;
            --sidebar-width: 260px;
            --page-bg: #f4f6f9;
            --card-border: #e7eaf0;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--page-bg);
            font-family: "Segoe UI", Arial, sans-serif;
            color: #343a40;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background: var(--navy-dark);
            color: white;
            z-index: 1050;
            display: flex;
            flex-direction: column;
            transition: width .25s, transform .25s;
        }

        .brand {
            height: 65px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 20px;
            font-size: 20px;
            font-weight: 700;
            color: white;
            text-decoration: none;
            border-bottom: 1px solid rgba(255, 255, 255, .1);
            white-space: nowrap;
            overflow: hidden;
        }

        .brand i {
            color: #65a7ff;
            font-size: 25px;
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, .1);
            overflow: hidden;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            min-width: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--navy-light);
            font-size: 18px;
        }

        .user-info {
            white-space: nowrap;
        }

        .user-info strong {
            display: block;
            font-size: 13px;
        }

        .user-info small {
            color: #aab8c8;
            font-size: 11px;
        }

        .sidebar-menu {
            padding: 15px 10px;
            flex: 1;
        }

        .sidebar-menu a,
        .sidebar-bottom a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 15px;
            margin-bottom: 5px;
            color: #c8d2df;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            white-space: nowrap;
            transition: .2s;
        }

        .sidebar-menu a i,
        .sidebar-bottom a i {
            font-size: 18px;
            min-width: 20px;
        }

        .sidebar-menu a:hover,
        .sidebar-bottom a:hover {
            background: rgba(255, 255, 255, .09);
            color: white;
        }

        .sidebar-menu a.active {
            background: var(--navy-light);
            color: white;
        }

        .sidebar-bottom {
            padding: 12px 10px;
            border-top: 1px solid rgba(255, 255, 255, .1);
        }

        .sidebar-bottom a {
            color: #ffb6b6;
            margin: 0;
        }

        .sidebar-bottom a:hover {
            background: rgba(220, 53, 69, .15);
            color: #ff7777;
        }

        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left .25s;
        }

        .navbar {
            height: 65px;
            background: white;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: center;
            padding: 0 25px;
        }

        .toggle-btn {
            border: 0;
            background: transparent;
            font-size: 23px;
            color: #495057;
        }

        .content {
            max-width: 1480px;
            margin: 0 auto;
            padding: 28px 32px;
        }

        .page-heading {
            margin-bottom: 24px;
        }

        .page-heading h4 {
            font-size: 24px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 6px;
        }

        .page-heading p {
            color: #7b8490;
            margin: 0;
            font-size: 14px;
        }

        .breadcrumb {
            font-size: 13px;
        }

        .form-card {
            background: white;
            border-radius: 12px;
            border: 1px solid var(--card-border);
            box-shadow: 0 3px 12px rgba(16, 35, 63, .045);
            margin-bottom: 20px;
            overflow: hidden;
        }

        .form-card-header {
            padding: 16px 22px;
            border-bottom: 1px solid #edf0f3;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
            color: var(--navy);
            background: #fbfcfe;
        }

        .form-card-header i {
            width: 34px;
            height: 34px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #eaf1f8;
            color: #3979bd;
            font-size: 17px;
        }

        .form-card-body {
            padding: 24px 22px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            min-height: 44px;
            border-color: #dce1e7;
            font-size: 13px;
            border-radius: 8px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3979bd;
            box-shadow: 0 0 0 .2rem rgba(57, 121, 189, .12);
        }

        .form-text {
            font-size: 11px;
            color: #788391;
        }

        .required {
            color: #dc3545;
        }

        .cover-preview {
            width: 145px;
            height: 190px;
            border: 2px dashed #d6dce5;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            background: #f7f9fc;
            color: #a0a9b5;
        }

        .cover-upload {
            display: grid;
            grid-template-columns: 145px minmax(0, 1fr);
            align-items: center;
            gap: 24px;
        }

        .cover-file-picker {
            position: relative;
        }

        .cover-file-input {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .cover-file-label {
            display: flex;
            align-items: center;
            min-height: 48px;
            margin: 0;
            overflow: hidden;
            border: 1px solid #dce1e7;
            border-radius: 9px;
            background: #fff;
            color: #465365;
            cursor: pointer;
            transition: border-color .15s, box-shadow .15s;
        }

        .cover-file-label:hover {
            border-color: #9aadc2;
        }

        .cover-file-input:focus-visible+.cover-file-label {
            border-color: #3979bd;
            outline: 3px solid rgba(57, 121, 189, .15);
            outline-offset: 2px;
        }

        .cover-file-button {
            display: inline-flex;
            align-items: center;
            align-self: stretch;
            gap: 8px;
            padding: 0 16px;
            border-right: 1px solid #dce1e7;
            background: #f6f8fb;
            color: var(--navy);
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .cover-file-name {
            min-width: 0;
            padding: 0 14px;
            overflow: hidden;
            color: #7b8490;
            font-size: 13px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .cover-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .cover-preview i {
            font-size: 42px;
        }

        .btn-primary {
            background: var(--navy);
            border-color: var(--navy);
        }

        .btn-primary:hover {
            background: var(--navy-light);
            border-color: var(--navy-light);
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            flex-wrap: wrap;
            gap: 10px;
            padding: 16px;
            margin-bottom: 24px;
            border: 1px solid var(--card-border);
            border-radius: 12px;
            background: #fff;
        }

        .form-actions .btn {
            min-height: 42px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding-left: 18px;
            padding-right: 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .sidebar.collapsed {
            width: 74px;
        }

        .sidebar.collapsed .brand span,
        .sidebar.collapsed .user-info,
        .sidebar.collapsed .sidebar-menu a span,
        .sidebar.collapsed .sidebar-bottom a span {
            display: none;
        }

        .sidebar.collapsed .brand,
        .sidebar.collapsed .sidebar-menu a,
        .sidebar.collapsed .sidebar-bottom a {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
        }

        .sidebar.collapsed .sidebar-user {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
        }

        .main-wrapper.expanded {
            margin-left: 74px;
        }

        .mobile-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .45);
            z-index: 1040;
        }

        @media(max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 260px;
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .main-wrapper,
            .main-wrapper.expanded {
                margin-left: 0;
            }

            .sidebar.collapsed {
                width: 260px;
            }

            .sidebar.collapsed .brand span,
            .sidebar.collapsed .user-info,
            .sidebar.collapsed .sidebar-menu a span,
            .sidebar.collapsed .sidebar-bottom a span {
                display: block;
            }

            .sidebar.collapsed .brand,
            .sidebar.collapsed .sidebar-menu a,
            .sidebar.collapsed .sidebar-bottom a {
                justify-content: flex-start;
                padding-left: 15px;
                padding-right: 15px;
            }

            .sidebar.collapsed .sidebar-user {
                justify-content: flex-start;
                padding: 20px;
            }

            .mobile-overlay.show {
                display: block;
            }

            .content {
                padding: 22px 20px;
            }

            .navbar {
                padding: 0 15px;
            }

            .form-card-body {
                padding: 20px;
            }
        }

        @media (max-width: 575.98px) {
            .content {
                padding: 18px 14px;
            }

            .page-heading h4 {
                font-size: 21px;
            }

            .form-card-header {
                padding: 14px 16px;
            }

            .form-card-body {
                padding: 17px 16px;
            }

            .cover-upload {
                grid-template-columns: minmax(0, 1fr);
                gap: 16px;
            }

            .cover-preview {
                justify-self: center;
            }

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
    <link href="<?= $baseUrl ?>/assets/css/book-form.css" rel="stylesheet">
</head>

<body>

    <?php require __DIR__ . '/../../views/layouts/admin/sidebar.php'; ?>
    <?php require __DIR__ . '/../../views/layouts/admin/header.php'; ?>

    <main class="content">

        <div class="page-heading">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <h4>Tambah Buku</h4>
                </div>

                <nav class="breadcrumb-custom" aria-label="breadcrumb">
                    <a href="<?= $baseUrl ?>/admin/dashboard">
                        <i class="bi bi-house-door"></i> Home
                    </a>
                    <i class="bi bi-chevron-right"></i>
                    <a href="<?= $baseUrl ?>/admin/buku">Data Buku</a>
                    <i class="bi bi-chevron-right"></i>
                    <span>Tambah Buku</span>
                </nav>
            </div>
        </div>

        <form id="bookForm" enctype="multipart/form-data">

            <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">

            <div class="form-card">
                <div class="form-card-header">
                    <i class="bi bi-info-circle"></i>
                    Informasi Buku
                </div>

                <div class="form-card-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="isbn" class="form-label">
                                ISBN <span class="required">*</span>
                            </label>
                            <input type="text" id="isbn" name="isbn" class="form-control"
                                placeholder="Nomor ISBN atau - jika tidak tersedia"
                                maxlength="30" required>
                            <div class="form-text">
                                Isi dengan tanda - jika ISBN tidak tersedia.
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="judul" class="form-label">Judul Buku <span class="required">*</span></label>
                            <input type="text" id="judul" name="judul" class="form-control"
                                placeholder="Masukkan judul buku"
                                maxlength="255" required>
                        </div>

                        <div class="col-md-6">
                            <label for="kategori" class="form-label">Kategori <span class="required">*</span></label>
                            <select id="kategori" name="kategori" class="form-select" required>
                                <option value="">Pilih kategori buku</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= $escape($category) ?>">
                                        <?= $escape($category) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="pengarang" class="form-label">Pengarang <span class="required">*</span></label>
                            <input type="text" id="pengarang" name="pengarang" class="form-control"
                                placeholder="Nama pengarang"
                                maxlength="150" required>
                        </div>

                        <div class="col-md-6">
                            <label for="penerbit" class="form-label">Penerbit <span class="required">*</span></label>
                            <input type="text" id="penerbit" name="penerbit" class="form-control"
                                placeholder="Nama penerbit"
                                maxlength="150" required>
                        </div>

                        <div class="col-md-6">
                            <label for="ukuran-halaman" class="form-label">Ukuran Halaman <span class="required">*</span></label>
                            <input type="text" id="ukuran-halaman" name="ukuran_halaman" class="form-control"
                                placeholder="Contoh: 17 x 24 cm"
                                maxlength="100" required>
                        </div>

                        <div class="col-md-6">
                            <label for="edisi-cetakan" class="form-label">Edisi / Cetakan <span class="required">*</span></label>
                            <input type="text" id="edisi-cetakan" name="edisi_cetakan" class="form-control"
                                placeholder="Contoh: Edisi 1, Cetakan 2"
                                maxlength="100" required>
                        </div>

                        <div class="col-md-6">
                            <label for="tahun-terbit" class="form-label">Tahun Terbit <span class="required">*</span></label>
                            <input type="number" id="tahun-terbit" name="tahun_terbit" class="form-control"
                                placeholder="Contoh: 2025"
                                min="1901" max="2155" required>
                        </div>

                    </div>
                </div>
            </div>

            <div class="form-card">
                <div class="form-card-header">
                    <i class="bi bi-image"></i>
                    Cover Buku
                </div>

                <div class="form-card-body">
                    <div class="cover-upload">
                        <div class="cover-preview" id="coverPreview">
                            <i class="bi bi-image"></i>
                        </div>

                        <div>
                            <label for="coverInput" class="form-label">Upload Cover</label>
                            <div class="cover-file-picker">
                                <input type="file" name="cover" id="coverInput"
                                    class="cover-file-input"
                                    accept=".jpg,.jpeg,.png,.webp">
                                <label for="coverInput" class="cover-file-label">
                                    <span class="cover-file-button">
                                        <i class="bi bi-cloud-arrow-up"></i>
                                        Pilih gambar
                                    </span>
                                    <span class="cover-file-name" id="coverFileName">
                                        Belum ada file dipilih
                                    </span>
                                </label>
                            </div>

                            <div class="form-text mt-2">
                                Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                                Cover bersifat opsional.
                            </div>

                            <button type="button" id="clearCover"
                                class="btn btn-sm btn-outline-danger mt-3 d-none">
                                <i class="bi bi-trash me-1"></i>
                                Hapus Cover
                            </button>
                        </div>

                    </div>
                </div>
            </div>

            <div class="form-card">
                <div class="form-card-header">
                    <i class="bi bi-link-45deg"></i>
                    Akses Buku Digital
                </div>

                <div class="form-card-body">
                    <label for="link-drive" class="form-label">Link Google Drive <span class="required">*</span></label>

                    <input type="url" id="link-drive" name="link_drive" class="form-control"
                        placeholder="https://drive.google.com/file/d/..."
                        required>

                    <div class="form-text">
                        Masukkan tautan Google Drive yang dapat diakses oleh pengguna.
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="<?= $baseUrl ?>/admin/buku" class="btn btn-light border">
                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali
                </a>

                <button type="reset" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                    Reset
                </button>

                <button type="submit" class="btn btn-primary px-4" id="submitButton">
                    <i class="bi bi-save me-1"></i>
                    Simpan Buku
                </button>
            </div>

        </form>

    </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const BASE_URL = <?= json_encode($baseUrl) ?>;

        // Preview cover
        const coverInput = document.getElementById('coverInput');
        const coverPreview = document.getElementById('coverPreview');
        const clearCover = document.getElementById('clearCover');
        const coverFileName = document.getElementById('coverFileName');

        let coverObjectUrl = null;

        function resetCoverPreview() {
            if (coverObjectUrl) {
                URL.revokeObjectURL(coverObjectUrl);
                coverObjectUrl = null;
            }

            coverPreview.innerHTML = '<i class="bi bi-image"></i>';
            coverInput.value = '';
            coverFileName.textContent = 'Belum ada file dipilih';
            clearCover.classList.add('d-none');
        }

        coverInput.addEventListener('change', function() {
            const file = this.files[0];

            if (!file) {
                resetCoverPreview();
                return;
            }

            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];

            if (!allowedTypes.includes(file.type)) {
                Swal.fire('Format tidak valid', 'Gunakan JPG, PNG, atau WEBP.', 'warning');
                resetCoverPreview();
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                Swal.fire('Ukuran terlalu besar', 'Ukuran cover maksimal 2 MB.', 'warning');
                resetCoverPreview();
                return;
            }

            coverFileName.textContent = file.name;

            if (coverObjectUrl) {
                URL.revokeObjectURL(coverObjectUrl);
            }

            coverObjectUrl = URL.createObjectURL(file);
            coverPreview.innerHTML = '';

            const image = document.createElement('img');
            image.src = coverObjectUrl;
            image.alt = 'Preview cover buku';

            coverPreview.appendChild(image);
            clearCover.classList.remove('d-none');
        });

        clearCover.addEventListener('click', resetCoverPreview);

        // Submit form
        const bookForm = document.getElementById('bookForm');
        const submitButton = document.getElementById('submitButton');

        bookForm.addEventListener('submit', async function(event) {
            event.preventDefault();

            if (!bookForm.checkValidity()) {
                bookForm.reportValidity();
                return;
            }

            const formData = new FormData(bookForm);

            submitButton.disabled = true;
            submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';

            try {
                const response = await fetch(BASE_URL + '/admin/buku/store', {
                    method: 'POST',
                    body: formData,
                    credentials: 'same-origin',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Gagal menyimpan data buku.');
                }

                await Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: result.message || 'Data buku berhasil ditambahkan.',
                    confirmButtonColor: '#10233F'
                });

                window.location.href = BASE_URL + '/admin/buku';

            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: error.message || 'Terjadi kesalahan saat menyimpan data.',
                    confirmButtonColor: '#10233F'
                });

                submitButton.disabled = false;
                submitButton.innerHTML = '<i class="bi bi-save me-1"></i> Simpan Buku';
            }
        });

        // Reset preview ketika form di-reset
        bookForm.addEventListener('reset', function() {
            setTimeout(resetCoverPreview, 0);
        });
    </script>
    <?php require __DIR__ . '/../../views/layouts/admin/footer.php'; ?>