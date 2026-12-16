<?= $this->extend('App\Modules\Shared\Views\layouts\main') ?>
<?= $this->section('title') ?>Edit Akun<?= $this->endSection() ?>
<?= $this->section('page_title') ?>Edit Akun<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="page-header"><div><h1 class="content-title">Edit Akun</h1><p class="content-subtitle">Perbarui identitas dan penugasan akun.</p></div></div>
<?php if ($message = session()->getFlashdata('error')) : ?><div class="alert alert-danger"><?= esc($message) ?></div><?php endif; ?>
<div class="order-table-card p-4 mb-4">
    <form action="<?= site_url('users/update/' . $user['id']) ?>" method="post">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nama</label><input class="form-control" type="text" name="name" maxlength="100" value="<?= esc(old('name', $user['name'])) ?>" required></div>
            <div class="col-md-6"><label class="form-label">Username</label><input class="form-control" type="text" name="username" minlength="3" maxlength="50" value="<?= esc(old('username', $user['username'])) ?>" required></div>
            <div class="col-md-6"><label class="form-label">Role</label><select class="form-select" name="role" id="user-role" required><?php foreach (['owner' => 'Owner', 'admin' => 'Admin', 'operator' => 'Operator', 'gudang' => 'Gudang'] as $value => $label) : ?><option value="<?= $value ?>" <?= old('role', $user['role']) === $value ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select></div>
            <div class="col-md-6" id="machine-field" hidden><label class="form-label">Mesin Operator</label><select class="form-select" name="mesin_id"><option value="">Pilih mesin aktif</option><?php foreach ($machines as $machine) : ?><option value="<?= $machine['id'] ?>" <?= (string) old('mesin_id', $user['mesin_id']) === (string) $machine['id'] ? 'selected' : '' ?>><?= esc($machine['nama_mesin']) ?><?= ($machine['status'] ?? 'aktif') === 'nonaktif' ? ' (nonaktif — penugasan saat ini)' : '' ?></option><?php endforeach; ?></select></div>
        </div>
        <div class="mt-4 d-flex gap-2"><button class="btn-primary-custom" type="submit">Simpan Perubahan</button><a class="btn btn-light" href="<?= site_url('users') ?>">Kembali</a></div>
    </form>
</div>
<div class="order-table-card p-4">
    <h2 class="h5 mb-2">Reset Password</h2>
    <p class="text-muted">Password baru akan langsung menggantikan password akun ini.</p>
    <form action="<?= site_url('users/reset-password/' . $user['id']) ?>" method="post" class="row g-3 align-items-end">
        <?= csrf_field() ?>
        <div class="col-md-6"><label class="form-label">Password baru</label><input class="form-control" type="password" name="password" minlength="8" autocomplete="new-password" required></div>
        <div class="col-md-auto"><button class="btn btn-outline-primary" type="submit">Reset Password</button></div>
    </form>
</div>
<script>
(() => {
    const role = document.getElementById('user-role');
    const field = document.getElementById('machine-field');
    const select = field.querySelector('select');
    const sync = () => { const show = role.value === 'operator'; field.hidden = !show; select.required = show; };
    role.addEventListener('change', sync); sync();
})();
</script>
<?= $this->endSection() ?>
