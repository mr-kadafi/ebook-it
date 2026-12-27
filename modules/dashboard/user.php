<?php

use App\Core\Auth;

Auth::requireLogin();

$baseUrl = '/projek-mrkadafi/projek/ebook-it';
$user = $user ?? Auth::user();
$books = $books ?? [];
$categories = $categories ?? [];
$search = $search ?? '';
$kategori = $kategori ?? '';
$totalBooks = $totalBooks ?? 0;
$page = $page ?? 1;
$totalPages = $totalPages ?? 1;
$limit = $limit ?? 12;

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

$coverUrl = static function ($cover) use ($baseUrl): ?string {
    $filename = basename((string) $cover);

    if (!preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/i', $filename)) {
        return null;
    }

    return $baseUrl . '/uploads/covers/' . $filename;
};

$categoryHues = [];
foreach ($categories as $index => $category) {
    $categoryHues[$category] = ($index * 137) % 360;
}

$queryParams = [];
if ($search !== '') {
    $queryParams['search'] = $search;
}
if ($kategori !== '') {
    $queryParams['kategori'] = $kategori;
}

$makePageUrl = static function (int $number) use ($baseUrl, $queryParams): string {
    return $baseUrl . '/katalog?' . http_build_query(
        array_merge($queryParams, ['page' => $number])
    );
};

$firstItem = $totalBooks > 0 ? (($page - 1) * $limit) + 1 : 0;
$lastItem = min($page * $limit, $totalBooks);
$userName = (string) ($user['nama'] ?? 'Pengguna');
$userInitial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($userName, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($userName, 0, 1));
$localHour = (int) (new DateTimeImmutable(
    'now',
    new DateTimeZone('Asia/Jakarta')
))->format('G');

if ($localHour >= 5 && $localHour < 11) {
    $greetingPeriod = 'pagi';
} elseif ($localHour >= 11 && $localHour < 15) {
    $greetingPeriod = 'siang';
} elseif ($localHour >= 15 && $localHour < 18) {
    $greetingPeriod = 'sore';
} else {
    $greetingPeriod = 'malam';
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Jelajahi koleksi buku digital teknologi EBook-IT.">
    <title>Katalog Buku | EBook-IT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= $baseUrl ?>/assets/css/appearance.css?v=2" rel="stylesheet">
    <script src="<?= $baseUrl ?>/assets/js/appearance-init.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --navy: #10233f;
            --navy-light: #183b63;
            --ink: #1e293b;
            --muted: #68778a;
            --canvas: #f5f7fb;
            --line: #e8edf4;
        }

        body {
            min-height: 100vh;
            background: var(--canvas);
            color: var(--ink);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        a {
            text-decoration: none;
        }

        .site-header {
            position: sticky;
            z-index: 10;
            top: 0;
            border-bottom: 1px solid var(--line);
            background: rgba(255, 255, 255, .96);
            backdrop-filter: blur(12px);
        }

        .brand {
            color: var(--navy);
            font-size: 1.2rem;
            font-weight: 750;
            letter-spacing: -.03em;
        }

        .brand-mark {
            display: inline-grid;
            width: 38px;
            height: 38px;
            margin-right: 9px;
            place-items: center;
            border-radius: 11px;
            background: var(--navy);
            color: #fff;
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--ink);
        }

        .user-avatar {
            display: grid;
            width: 37px;
            height: 37px;
            place-items: center;
            border-radius: 50%;
            background: #e9eff8;
            color: var(--navy);
            font-weight: 700;
        }

        .page-shell {
            width: min(1160px, calc(100% - 40px));
            margin: 0 auto;
        }

        .hero {
            position: relative;
            overflow: hidden;
            margin: 34px 0 28px;
            padding: clamp(28px, 5vw, 52px);
            border-radius: 20px;
            background: linear-gradient(115deg, #10233f, #1e4a76);
            color: #fff;
            box-shadow: 0 16px 35px rgba(16, 35, 63, .14);
        }

        .hero::after {
            position: absolute;
            right: 5%;
            bottom: -100px;
            width: 300px;
            height: 300px;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 50%;
            box-shadow: 0 0 0 35px rgba(255, 255, 255, .035),
                0 0 0 75px rgba(255, 255, 255, .025);
            content: "";
        }

        .hero-copy {
            position: relative;
            z-index: 1;
            max-width: 670px;
        }

        .eyebrow {
            color: #bed5f0;
            font-size: .76rem;
            font-weight: 700;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .hero h1 {
            margin: 12px 0;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 750;
            letter-spacing: -.04em;
        }

        .hero p {
            max-width: 560px;
            margin: 0;
            color: #d8e3f0;
            font-size: 1rem;
            line-height: 1.7;
        }

        .hero .hero-greeting {
            margin-bottom: 10px;
            color: #fff;
            font-size: 1.08rem;
        }

        .wave-hand {
            display: inline-block;
            margin-right: 5px;
            transform-origin: 70% 70%;
            animation: wave-hand 1.8s ease-in-out infinite;
        }

        @keyframes wave-hand {

            0%,
            60%,
            100% {
                transform: rotate(0deg);
            }

            10%,
            30% {
                transform: rotate(14deg);
            }

            20%,
            40% {
                transform: rotate(-8deg);
            }

            50% {
                transform: rotate(10deg);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .wave-hand {
                animation: none;
            }
        }

        .catalog-toolbar {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 20px;
        }

        .catalog-heading h2 {
            margin: 0 0 5px;
            font-size: 1.35rem;
            font-weight: 750;
            letter-spacing: -.02em;
        }

        .catalog-heading p {
            margin: 0;
            color: var(--muted);
            font-size: .9rem;
        }

        .filter-panel {
            display: grid;
            width: min(620px, 100%);
            grid-template-columns: minmax(0, 1.4fr) minmax(160px, .8fr) auto;
            gap: 9px;
        }

        .filter-panel .form-control,
        .filter-panel .form-select,
        .filter-panel .btn {
            min-height: 43px;
            border-color: #dce3ec;
            font-size: .88rem;
        }

        .btn-navy {
            border-color: var(--navy);
            background: var(--navy);
            color: #fff;
        }

        .btn-navy:hover {
            border-color: var(--navy-light);
            background: var(--navy-light);
            color: #fff;
        }

        .result-summary {
            display: flex;
            justify-content: space-between;
            margin: 20px 0 14px;
            color: var(--muted);
            font-size: .86rem;
        }

        .book-card {
            height: 100%;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 5px 17px rgba(31, 48, 72, .045);
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .book-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 26px rgba(31, 48, 72, .11);
        }

        .book-cover {
            display: grid;
            height: 220px;
            overflow: hidden;
            place-items: center;
            background: linear-gradient(145deg, #edf2f8, #dfe7f1);
        }

        .book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .book-cover-placeholder {
            color: #8b9bb0;
            font-size: 3.5rem;
        }

        .book-card-body {
            display: flex;
            min-height: 168px;
            flex-direction: column;
            padding: 17px;
        }

        .book-category {
            width: fit-content;
            margin-bottom: 12px;
            padding: 5px 9px;
            border-radius: 999px;
            background: hsl(var(--category-hue) 72% 94%);
            color: hsl(var(--category-hue) 52% 34%);
            font-size: .72rem;
            font-weight: 700;
        }

        .book-title {
            display: -webkit-box;
            overflow: hidden;
            margin: 0;
            color: var(--ink);
            font-size: 1rem;
            font-weight: 750;
            line-height: 1.45;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
        }

        .book-action {
            margin-top: auto;
            padding-top: 15px;
        }

        .book-cover-preview {
            width: 100%;
            padding: 0;
            border: 0;
            cursor: zoom-in;
        }

        .book-cover-preview:focus-visible {
            outline: 3px solid #80aef2;
            outline-offset: -3px;
        }

        .swal2-image {
            max-width: min(80vw, 560px);
            max-height: 75vh;
            object-fit: contain;
        }

        .empty-state {
            padding: 64px 20px;
            border: 1px dashed #ced7e3;
            border-radius: 16px;
            background: #fff;
            color: var(--muted);
            text-align: center;
        }

        .empty-state i {
            display: block;
            margin-bottom: 14px;
            color: #9aabc0;
            font-size: 2.5rem;
        }

        .pagination .page-link {
            color: var(--navy);
        }

        .pagination .active .page-link {
            border-color: var(--navy);
            background: var(--navy);
            color: #fff;
        }

        .site-footer {
            margin-top: 48px;
            padding: 20px 0;
            border-top: 1px solid var(--line);
            color: var(--muted);
            font-size: .82rem;
        }

        @media (max-width: 767.98px) {
            .page-shell {
                width: min(100% - 28px, 600px);
            }

            .hero {
                margin-top: 22px;
                border-radius: 15px;
            }

            .catalog-toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .filter-panel {
                grid-template-columns: 1fr 1fr;
            }

            .filter-panel .search-field {
                grid-column: 1 / -1;
            }

            .filter-panel .form-select {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 420px) {
            .user-name {
                display: none;
            }

            .filter-panel {
                grid-template-columns: 1fr;
            }

            .filter-panel .search-field,
            .filter-panel .form-select {
                grid-column: auto;
            }
        }
    </style>
</head>

<body>
    <header class="site-header">
        <div class="page-shell d-flex min-vh-0 align-items-center justify-content-between py-3">
            <a class="brand d-flex align-items-center" href="<?= $baseUrl ?>/katalog">
                <span class="brand-mark"><i class="bi bi-book-half"></i></span>
                EBook-IT
            </a>

            <div class="d-flex align-items-center gap-3">
                <div class="appearance-controls" role="group" aria-label="Pengaturan tampilan">
                    <button class="appearance-control"
                        type="button"
                        data-theme-toggle
                        aria-label="Ubah tema">
                        <i class="bi bi-moon-stars" aria-hidden="true"></i>
                    </button>
                    <button class="appearance-control"
                        type="button"
                        data-language-toggle
                        aria-label="Ganti bahasa">
                        ID
                    </button>
                </div>
                <?php if (($user['role'] ?? '') === 'admin'): ?>
                    <a class="btn btn-sm btn-outline-secondary d-none d-sm-inline-flex"
                        href="<?= $baseUrl ?>/admin/dashboard">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                <?php endif; ?>
                <div class="user-chip">
                    <span class="user-avatar"><?= $escape($userInitial) ?></span>
                    <span class="user-name small fw-semibold"><?= $escape($userName) ?></span>
                </div>
                <a class="btn btn-sm btn-outline-secondary"
                    href="<?= $baseUrl ?>/logout"
                    aria-label="Keluar">
                    <i class="bi bi-box-arrow-right me-sm-1"></i>
                    <span class="d-none d-sm-inline">Keluar</span>
                </a>
            </div>
        </div>
    </header>

    <main class="page-shell">
        <section class="hero">
            <div class="hero-copy">
                <div class="eyebrow">Perpustakaan digital teknologi</div>
                <h1>Belajar dan temukan inspirasi.</h1>
                <p class="hero-greeting">
                    <strong>
                        Halo, <?= $escape($userName) ?>! Selamat <?= ucfirst($greetingPeriod) ?>.
                        <span class="wave-hand" aria-hidden="true">👋</span>
                    </strong>
                </p>
                <p>
                    Jelajahi koleksi buku teknologi pilihan dan temukan bacaan
                    yang mendukung perjalanan belajarmu.
                </p>
            </div>
        </section>

        <section aria-labelledby="catalog-title">
            <div class="catalog-toolbar">
                <div class="catalog-heading">
                    <h2 id="catalog-title">Jelajahi koleksi</h2>
                    <p>Cari berdasarkan judul, pengarang, penerbit, atau kategori.</p>
                </div>

                <form class="filter-panel"
                    action="<?= $baseUrl ?>/katalog"
                    method="GET"
                    data-live-filter
                    data-results="catalog-results">
                    <input class="form-control search-field"
                        type="search"
                        name="search"
                        value="<?= $escape($search) ?>"
                        placeholder="Cari buku..."
                        aria-label="Cari buku">
                    <select class="form-select"
                        name="kategori"
                        aria-label="Filter kategori">
                        <option value="">Semua kategori</option>
                        <?php foreach ($categories as $item): ?>
                            <option value="<?= $escape($item) ?>"
                                <?= $kategori === $item ? 'selected' : '' ?>>
                                <?= $escape($item) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>

            <div id="catalog-results"
                data-current-page="<?= (int) $page ?>"
                aria-live="polite">
                <div class="result-summary">
                    <span>
                        Menampilkan <strong><?= $firstItem ?>–<?= $lastItem ?></strong>
                        dari <strong><?= $totalBooks ?></strong> buku
                    </span>
                    <?php if ($search !== '' || $kategori !== ''): ?>
                        <a href="<?= $baseUrl ?>/katalog">Hapus filter</a>
                    <?php endif; ?>
                </div>

                <?php if (empty($books)): ?>
                    <div class="empty-state">
                        <i class="bi bi-search"></i>
                        <h3 class="h5 fw-bold text-dark">Buku tidak ditemukan</h3>
                        <p class="mb-0">
                            Coba kata kunci lain atau pilih kategori yang berbeda.
                        </p>
                    </div>
                <?php else: ?>
                    <div class="row g-3 g-lg-4">
                        <?php foreach ($books as $book): ?>
                            <?php
                            $bookCover = $coverUrl($book['cover'] ?? '');
                            $bookTitle = (string) ($book['judul'] ?? 'Tanpa judul');
                            $bookCategory = (string) ($book['kategori'] ?? 'Umum');
                            $categoryHue = $categoryHues[$bookCategory] ?? 215;
                            $hasDriveLink = $isSafeDriveUrl($book['link_drive'] ?? null);
                            ?>
                            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                                <article class="book-card">
                                    <?php if ($bookCover !== null): ?>
                                        <button class="book-cover book-cover-preview"
                                            type="button"
                                            data-cover-url="<?= $escape($bookCover) ?>"
                                            data-cover-title="<?= $escape($bookTitle) ?>"
                                            aria-label="Perbesar sampul <?= $escape($bookTitle) ?>">
                                            <img src="<?= $escape($bookCover) ?>"
                                                alt="Sampul <?= $escape($bookTitle) ?>"
                                                loading="lazy">
                                        </button>
                                    <?php else: ?>
                                        <div class="book-cover">
                                            <i class="bi bi-book book-cover-placeholder"
                                                aria-hidden="true"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="book-card-body">
                                        <span class="book-category"
                                            style="--category-hue: <?= (int) $categoryHue ?>;">
                                            <?= $escape($bookCategory) ?>
                                        </span>
                                        <h3 class="book-title"><?= $escape($bookTitle) ?></h3>
                                        <div class="book-action">
                                            <?php if ($hasDriveLink): ?>
                                                <a class="btn btn-navy btn-sm w-100"
                                                    href="<?= $escape($book['link_drive']) ?>"
                                                    target="_blank"
                                                    rel="noopener noreferrer">
                                                    <i class="bi bi-book-half me-1"></i> Baca buku
                                                </a>
                                            <?php else: ?>
                                                <button class="btn btn-outline-secondary btn-sm w-100"
                                                    type="button"
                                                    disabled>
                                                    Buku belum tersedia
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($totalPages > 1): ?>
                    <nav class="mt-4" aria-label="Navigasi halaman katalog">
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                                <a class="page-link"
                                    href="<?= $makePageUrl(max(1, $page - 1)) ?>"
                                    aria-label="Halaman sebelumnya">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            </li>
                            <?php
                            $startPage = max(1, $page - 2);
                            $endPage = min($totalPages, $page + 2);
                            ?>
                            <?php for ($number = $startPage; $number <= $endPage; $number++): ?>
                                <li class="page-item <?= $page === $number ? 'active' : '' ?>">
                                    <a class="page-link"
                                        href="<?= $makePageUrl($number) ?>"
                                        <?= $page === $number ? 'aria-current="page"' : '' ?>>
                                        <?= $number ?>
                                    </a>
                                </li>
                            <?php endfor; ?>
                            <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                                <a class="page-link"
                                    href="<?= $makePageUrl(min($totalPages, $page + 1)) ?>"
                                    aria-label="Halaman berikutnya">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </section>

        <footer class="site-footer d-flex flex-wrap justify-content-between gap-2">
            <span><strong>EBook-IT</strong> &copy; <?= date('Y') ?></span>
            <span>Temukan bacaan. Kembangkan pengetahuan.</span>
            <span>Created by <strong>Mu'ammar Kadafi</strong>.</span>
        </footer>
    </main>
    <script src="<?= $baseUrl ?>/assets/js/admin-table-filters.js"></script>
    <script src="<?= $baseUrl ?>/assets/js/appearance.js?v=2"></script>
    <script src="<?= $baseUrl ?>/assets/js/i18n.js?v=4"></script>
    <script>
        document.addEventListener('click', function(event) {
            const cover = event.target.closest('.book-cover-preview');
            if (cover) {
                Swal.fire({
                    title: cover.dataset.coverTitle,
                    imageUrl: cover.dataset.coverUrl,
                    imageAlt: 'Sampul ' + cover.dataset.coverTitle,
                    imageWidth: 'auto',
                    imageHeight: 'auto',
                    showCloseButton: true,
                    showConfirmButton: false
                });
                return;
            }

            const logoutLink = event.target.closest('a[href$="/logout"]');
            if (!logoutLink) {
                return;
            }

            event.preventDefault();
            Swal.fire({
                title: 'Keluar dari akun?',
                text: 'Anda yakin ingin mengakhiri sesi sekarang?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, keluar',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#10233F',
                cancelButtonColor: '#6c757d',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = logoutLink.href;
                }
            });
        });
    </script>
</body>

</html>