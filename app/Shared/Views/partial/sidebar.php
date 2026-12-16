<aside class="erp-sidebar">

    <!-- LOGO -->
    <div class="sidebar-brand">
        <div class="brand-logo">
            BP
        </div>

        <div class="brand-text">
            <div class="brand-name">Bilal Print</div>
            <div class="brand-subtitle">ERP System</div>
        </div>
    </div>


    <!-- MENU -->
    <nav class="sidebar-menu">

        <!-- DASHBOARD -->
        <div class="menu-section">
            <div class="menu-section-title">
                UTAMA
            </div>

            <a href="<?= site_url('dashboard') ?>" class="menu-item">
                <span class="menu-icon">
                    ⌂
                </span>

                <span class="menu-text">
                    Dashboard
                </span>
            </a>
        </div>


        <?php if (session()->get('role') === 'owner') : ?>
        <!-- ADMINISTRASI OWNER -->
        <div class="menu-section">
            <div class="menu-section-title">ADMINISTRASI</div>
            <a href="<?= site_url('users') ?>" class="menu-item">
                <span class="menu-icon">👤</span>
                <span class="menu-text">Manajemen User</span>
            </a>
        </div>
        <?php endif; ?>


        <!-- TRANSAKSI -->
        <div class="menu-section">

            <div class="menu-section-title">
                TRANSAKSI
            </div>

            <a href="<?= site_url('order') ?>" class="menu-item">
                <span class="menu-icon">
                    🛒
                </span>

                <span class="menu-text">
                    Order
                </span>
            </a>

            <a href="<?= site_url('production') ?>" class="menu-item">
                <span class="menu-icon">
                    ⚙
                </span>

                <span class="menu-text">
                    Produksi
                </span>
            </a>

            <a href="<?= site_url('payments') ?>" class="menu-item">
                <span class="menu-icon">
                    💳
                </span>

                <span class="menu-text">
                    Pembayaran
                </span>
            </a>
        </div>


        <!-- INVENTORY -->
        <div class="menu-section">

            <div class="menu-section-title">
                INVENTORY
            </div>

            <a href="<?= site_url('inventory') ?>" class="menu-item">
                <span class="menu-icon">
                    📦
                </span>

                <span class="menu-text">
                    Persediaan
                </span>
            </a>

            <a href="<?= site_url('purchases') ?>" class="menu-item">
                <span class="menu-icon">
                    🚚
                </span>

                <span class="menu-text">
                    Pembelian
                </span>
            </a>

            <a href="<?= site_url('stock-opname') ?>" class="menu-item">
                <span class="menu-icon">
                    📋
                </span>

                <span class="menu-text">
                    Stock Opname
                </span>
            </a>
        </div>


        <!-- MASTER DATA -->
        <div class="menu-section">

            <div class="menu-section-title">
                MASTER DATA
            </div>

            <a href="<?= site_url('customers') ?>" class="menu-item">
                <span class="menu-icon">
                    👥
                </span>

                <span class="menu-text">
                    Customer
                </span>
            </a>

            <a href="<?= site_url('master-products') ?>" class="menu-item">
                <span class="menu-icon">
                    🏷
                </span>

                <span class="menu-text">
                    Master Produk
                </span>
            </a>

            <a href="<?= site_url('master-services') ?>" class="menu-item">
                <span class="menu-icon">
                    🛠
                </span>

                <span class="menu-text">
                    Master Jasa
                </span>
            </a>

            <a href="<?= site_url('suppliers') ?>" class="menu-item">
                <span class="menu-icon">
                    🏢
                </span>

                <span class="menu-text">
                    Supplier
                </span>
            </a>
        </div>


        <!-- LAPORAN -->
        <div class="menu-section">

            <div class="menu-section-title">
                LAPORAN
            </div>

            <a href="<?= site_url('reports') ?>" class="menu-item">
                <span class="menu-icon">
                    📊
                </span>

                <span class="menu-text">
                    Laporan
                </span>
            </a>

            <a href="<?= site_url('activity-log') ?>" class="menu-item">
                <span class="menu-icon">
                    🕒
                </span>

                <span class="menu-text">
                    Activity Log
                </span>
            </a>
        </div>

    </nav>


    <!-- USER -->
    <div class="sidebar-user">

        <div class="user-avatar">
            <?= strtoupper(substr(session()->get('name') ?? 'U', 0, 1)) ?>
        </div>

        <div class="user-info">

            <div class="user-name">
                <?= esc(session()->get('name') ?? 'User') ?>
            </div>

            <div class="user-role">
                <?= esc(session()->get('role') ?? 'Administrator') ?>
            </div>

        </div>

    </div>

</aside>