<?php
    $userName = trim((string) (session()->get('name') ?? 'User'));
    $userRole = (string) (session()->get('role') ?? '');
    $roleLabels = [
        'owner'    => 'Owner',
        'admin'    => 'Admin',
        'operator' => 'Operator Produksi',
        'gudang'   => 'Gudang',
    ];
    $roleLabel = $roleLabels[$userRole] ?? 'Pengguna';
    $avatarInitial = function_exists('mb_substr')
        ? mb_strtoupper(mb_substr($userName !== '' ? $userName : 'U', 0, 1))
        : strtoupper(substr($userName !== '' ? $userName : 'U', 0, 1));
?>
<nav class="erp-navbar">
    <div class="navbar-left">
        <button type="button" id="sidebarToggle" class="sidebar-toggle">
        ☰
    </button>
        <div>
            <div class="page-title">ERP Bilal Print</div>
            <div class="page-breadcrumb"><?= esc(trim(strip_tags((string) $this->renderSection('page_title'))) ?: 'Bilal Print') ?></div>
        </div>
    </div>

    <div class="navbar-right">
        <button type="button"
            id="themeToggle"
            class="theme-toggle"
            aria-label="Aktifkan tema terang"
            title="Ganti tema">
            <i data-lucide="sun" aria-hidden="true"></i>
            <span class="theme-toggle-label">Tema</span>
        </button>

        <div class="navbar-user">
            <div class="navbar-user-avatar"><?= esc($avatarInitial) ?></div>
            <div class="navbar-user-info">
                <div class="navbar-user-name"><?= esc($userName !== '' ? $userName : 'User') ?></div>
                <div class="navbar-user-role"><?= esc($roleLabel) ?></div>
            </div>
        </div>

        <a href="<?= base_url('logout') ?>" class="navbar-logout">   Logout   </a>
    </div>
</nav>
