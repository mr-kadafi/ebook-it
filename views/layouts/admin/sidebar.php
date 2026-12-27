<?php
$adminShellName = (string) ($admin['nama'] ?? 'Administrator');
$adminShellInitial = strtoupper(substr($adminShellName !== '' ? $adminShellName : 'A', 0, 1));
$activeAdminPage = $activeAdminPage ?? '';
$adminShellEscape = static function ($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
};
?>

<aside class="main-sidebar" id="mainSidebar">
    <a href="<?= $baseUrl ?>/admin/dashboard" class="brand-link">
        <span class="brand-icon"><i class="bi bi-book-half"></i></span>
        <span class="brand-text">EBook-IT</span>
    </a>

    <div class="sidebar-content">
        <div class="user-panel">
            <div class="user-avatar"><?= $adminShellEscape($adminShellInitial) ?></div>
            <div class="user-info">
                <strong><?= $adminShellEscape($adminShellName) ?></strong>
                <small>Administrator</small>
            </div>
        </div>

        <nav class="sidebar-nav" aria-label="Navigasi admin">
            <a href="<?= $baseUrl ?>/admin/dashboard"
                class="nav-link-custom <?= $activeAdminPage === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>

            <a href="<?= $baseUrl ?>/admin/buku"
                class="nav-link-custom <?= $activeAdminPage === 'books' ? 'active' : '' ?>">
                <i class="bi bi-book"></i>
                <span>Data Buku</span>
            </a>

            <a href="<?= $baseUrl ?>/admin/users"
                class="nav-link-custom <?= $activeAdminPage === 'users' ? 'active' : '' ?>">
                <i class="bi bi-people"></i>
                <span>Data Pengguna</span>
            </a>
        </nav>
    </div>

    <div class="sidebar-bottom">
        <a href="<?= $baseUrl ?>/logout"
            class="nav-link-custom logout-link"
            id="logoutButton">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>

<div class="sidebar-overlay" id="sidebarOverlay"></div>