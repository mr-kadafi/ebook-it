<div class="main-content">
    <header class="main-header">
        <div class="navbar-left">
            <button class="sidebar-toggle"
                id="sidebarToggle"
                type="button"
                aria-label="Buka atau tutup sidebar"
                aria-controls="mainSidebar"
                aria-expanded="true">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
            <span class="navbar-title small d-none d-sm-inline">EBook-IT Administration</span>
        </div>

        <div class="navbar-right">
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
            <div class="navbar-user">
                <div class="navbar-user-avatar"><?= htmlspecialchars((string) ($adminShellInitial ?? ''), ENT_QUOTES, 'UTF-8') ?></div>
                <span class="small text-secondary d-none d-sm-inline">
                    <?= htmlspecialchars((string) ($adminShellName ?? ''), ENT_QUOTES, 'UTF-8') ?>
                </span>
            </div>
        </div>
    </header>