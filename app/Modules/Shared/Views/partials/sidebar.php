<?php
    $role = (string) (session()->get('role') ?? '');
    $userName = trim((string) (session()->get('name') ?? 'User'));
    $avatarInitial = function_exists('mb_substr')
        ? mb_strtoupper(mb_substr($userName !== '' ? $userName : 'U', 0, 1))
        : strtoupper(substr($userName !== '' ? $userName : 'U', 0, 1));
?>
<aside class="erp-sidebar">
   <button type="button"
        class="sidebar-mobile-close"
        id="sidebarMobileClose"
        onclick="document.querySelector('.erp-sidebar').classList.remove('show')">
    &times;
</button>
    <div class="sidebar-brand">
        <div class="brand-logo">BP</div>
        <div class="brand-text">
            <div class="brand-name">Bilal Print</div>
            <div class="brand-subtitle">ERP System</div>
        </div>
    </div>

    <nav class="sidebar-menu">
        <?php if (in_array($role, ['owner', 'admin'], true)) : ?>
            <div class="menu-section">
                <div class="menu-section-title">UTAMA</div>
                <a href="<?= site_url('dashboard') ?>" class="menu-item">
                    <span class="menu-icon"><i data-lucide="layout-dashboard" aria-hidden="true"></i></span>
                    <span class="menu-text">Dashboard</span>
                </a>
            </div>
        <?php endif; ?>

        <?php if ($role === 'owner') : ?>
            <div class="menu-section">
                <div class="menu-section-title">ADMINISTRASI</div>
                <a href="<?= site_url('users') ?>" class="menu-item">
                    <span class="menu-icon"><i data-lucide="users" aria-hidden="true"></i></span>
                    <span class="menu-text">Manajemen User</span>
                </a>
            </div>
        <?php endif; ?>

        <?php if ($role === 'admin') : ?>
            <div class="menu-section">
                <div class="menu-section-title">TRANSAKSI</div>
                <a href="<?= site_url('order') ?>" class="menu-item">
                    <span class="menu-icon"><i data-lucide="shopping-cart" aria-hidden="true"></i></span>
                    <span class="menu-text">Order</span>
                </a>
            </div>
            <div class="menu-section">
                <div class="menu-section-title">MASTER DATA</div>
                <a href="<?= site_url('master-jasa') ?>" class="menu-item">
                    <span class="menu-icon"><i data-lucide="wrench" aria-hidden="true"></i></span>
                    <span class="menu-text">Master Jasa</span>
                </a>
            </div>
        <?php endif; ?>

        <?php if ($role === 'operator') : ?>
            <div class="menu-section">
                <div class="menu-section-title">PRODUKSI</div>
                <a href="<?= site_url('production') ?>" class="menu-item">
                    <span class="menu-icon"><i data-lucide="settings" aria-hidden="true"></i></span>
                    <span class="menu-text">Produksi</span>
                </a>
            </div>
        <?php endif; ?>

        <?php if (in_array($role, ['owner', 'admin', 'gudang'], true)) : ?>
            <div class="menu-section">
                <div class="menu-section-title">GUDANG</div>
                <a href="<?= site_url('gudang/master') ?>" class="menu-item">
                    <span class="menu-icon"><i data-lucide="package" aria-hidden="true"></i></span>
                    <span class="menu-text">Master Gudang</span>
                </a>
            </div>
        <?php endif; ?>
    </nav>

    <div class="sidebar-user">
        <div class="user-avatar"><?= esc($avatarInitial) ?></div>
        <div class="user-info">
            <div class="user-name"><?= esc($userName !== '' ? $userName : 'User') ?></div>
            <div class="user-role"><?= esc(ucfirst($role !== '' ? $role : 'pengguna')) ?></div>
        </div>
    </div>
</aside>
