<?= $this->extend('App\\Modules\\Shared\\Views\\layouts\\main') ?>

<?= $this->section('title') ?>
Dashboard
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="dashboard-header">
    <div>
        <h1 class="content-title">Dashboard</h1>
        <p class="content-subtitle">Selamat datang di Bilal Print ERP.</p>
    </div>
</div>

<div class="dashboard-section">
    <div class="section-header">
        <div>
            <h2>Halo, <?= esc(session()->get('name') ?? 'Pengguna') ?>!</h2>
            <p class="section-subtitle">
                Silakan gunakan menu di samping untuk melanjutkan pekerjaan.
                Informasi ringkasan akan ditampilkan setelah sumber data operasionalnya siap.
            </p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
