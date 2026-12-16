<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>

<div class="row vh-100 align-items-center justify-content-center">

    <div class="col-md-4">

        <div class="card shadow">

            <div class="card-body">

                <h3 class="text-center mb-4">
                    ERP Bilal Print
                </h3>

                <form action="<?= site_url('auth/login') ?>" method="post">

                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label>Username</label>

                        <input
                            type="text"
                            name="username"
                            class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Password</label>

                        <input
                            type="password"
                            name="password"
                            class="form-control">
                    </div>

                    <button class="btn btn-primary w-100">
                        Login
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<?= $this->endSection() ?>