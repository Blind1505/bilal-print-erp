<?= $this->extend('App\Modules\Shared\Views\layouts\main') ?>

<?= $this->section('title') ?>Manajemen User<?= $this->endSection() ?>
<?= $this->section('page_title') ?>Manajemen User<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-header">
    <div>
        <h1 class="content-title">Manajemen User</h1>
        <p class="content-subtitle">Kelola akun Owner, Admin, Operator, dan Gudang.</p>
    </div>
    <div class="page-header-action">
        <a href="<?= site_url('users/create') ?>" class="btn-primary-custom">+ Tambah Akun</a>
    </div>
</div>

<?php if ($message = session()->getFlashdata('success')) : ?>
    <div class="alert alert-success"><?= esc($message) ?></div>
<?php endif; ?>
<?php if ($message = session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger"><?= esc($message) ?></div>
<?php endif; ?>

<div class="order-table-card">
    <div class="table-header">
        <div><h2>Daftar Akun</h2><p>Akun yang terhapus tidak ditampilkan.</p></div>
        <div class="table-total"><?= count($users) ?> Akun</div>
    </div>
    <div class="table-responsive">
        <table class="order-table">
            <thead><tr><th>No</th><th>Nama</th><th>Username</th><th>Role</th><th>Mesin</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if (empty($users)) : ?>
                <tr><td colspan="7" class="text-center py-4">Belum ada akun.</td></tr>
            <?php else : ?>
                <?php foreach ($users as $i => $user) : ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><strong><?= esc($user['name']) ?></strong></td>
                        <td><?= esc($user['username']) ?></td>
                        <td><?= esc(ucfirst($user['role'])) ?></td>
                        <td><?= $user['role'] === 'operator' ? esc($user['nama_mesin'] ?? 'Belum ditentukan') : '—' ?></td>
                        <td>
                            <?php if ((int) $user['is_active'] === 1) : ?>
                                <span class="status-badge status-finished">Aktif</span>
                            <?php else : ?>
                                <span class="status-badge status-waiting">Nonaktif</span>
                            <?php endif; ?>
                        </td>
                        <td style="white-space: nowrap;">
                            <a class="table-action" href="<?= site_url('users/edit/' . $user['id']) ?>">Edit</a>
                            <form action="<?= site_url('users/toggle-status/' . $user['id']) ?>" method="post" style="display:inline;">
                                <?= csrf_field() ?>
                                <button type="submit" class="table-action" style="border:0;background:none;padding:0;" <?= (int) $user['id'] === (int) session()->get('user_id') ? 'disabled title="Akun yang sedang digunakan"' : '' ?>>
                                    <?= (int) $user['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
