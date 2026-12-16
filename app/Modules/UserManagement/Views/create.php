<?= $this->extend('App\Modules\Shared\Views\layouts\main') ?>
<?= $this->section('title') ?>Tambah Akun<?= $this->endSection() ?>
<?= $this->section('page_title') ?>Tambah Akun<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="page-header"><div><h1 class="content-title">Tambah Akun</h1><p class="content-subtitle">Buat akun untuk anggota tim Bilal Print.</p></div></div>
<?php if ($message = session()->getFlashdata('error')) : ?><div class="alert alert-danger"><?= esc($message) ?></div><?php endif; ?>
<div class="order-table-card p-4">
    <form action="<?= site_url('users/store') ?>" method="post">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Nama</label><input class="form-control" type="text" name="name" maxlength="100" value="<?= esc(old('name')) ?>" required></div>
            <div class="col-md-6"><label class="form-label">Username</label><input class="form-control" type="text" name="username" minlength="3" maxlength="50" value="<?= esc(old('username')) ?>" required><small class="text-muted">3–50 karakter: huruf, angka, titik, garis bawah, atau tanda hubung.</small></div>
            <div class="col-md-6"><label class="form-label">Role</label><select class="form-select" name="role" id="user-role" required><option value="">Pilih role</option><?php foreach (['owner' => 'Owner', 'admin' => 'Admin', 'operator' => 'Operator', 'gudang' => 'Gudang'] as $value => $label) : ?><option value="<?= $value ?>" <?= old('role') === $value ? 'selected' : '' ?>><?= $label ?></option><?php endforeach; ?></select></div>
            <div class="col-md-6" id="machine-field" hidden><label class="form-label">Mesin Operator</label><select class="form-select" name="mesin_id"><option value="">Pilih mesin aktif</option><?php foreach ($machines as $machine) : ?><option value="<?= $machine['id'] ?>" <?= old('mesin_id') == $machine['id'] ? 'selected' : '' ?>><?= esc($machine['nama_mesin']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-6"><label class="form-label">Password awal</label><input class="form-control" type="password" name="password" minlength="8" autocomplete="new-password" required><small class="text-muted">Minimal 8 karakter.</small></div>
        </div>
        <div class="mt-4 d-flex gap-2"><button class="btn-primary-custom" type="submit">Simpan Akun</button><a class="btn btn-light" href="<?= site_url('users') ?>">Batal</a></div>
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
