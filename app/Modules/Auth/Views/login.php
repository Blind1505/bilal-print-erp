<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($title ?? 'Login ERP') ?></title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">

    <!-- Custom -->
    <link rel="stylesheet" href="<?= base_url('assets/css/login.css') ?>">
</head>

<body>

<div class="container-fluid vh-100">
    <div class="row h-100">

        <!-- Left -->
       <div class="col-md-5 d-flex bg-primary text-white align-items-center justify-content-center">

            <div class="text-center">

                <img src="<?= base_url('assets/images/b.png') ?>"
                     width="120"
                     class="mb-4">

                <h2 class="fw-bold">
                    ERP Bilal Print
                </h2>

                <p class="mt-3">
                    Sistem Enterprise Resource Planning
                    <br>
                    Bilal Print
                </p>

            </div>

        </div>

        <!-- Right -->
        <div class="col-md-7 d-flex align-items-center justify-content-center">

            <div class="login-card">

                <h3 class="fw-bold mb-2">
                    Login
                </h3>

                <p class="text-muted mb-4">
                    Silakan masuk ke sistem.
                </p>

                <?php if(session()->getFlashdata('error')) : ?>

                    <div class="alert alert-danger">

                        <?= session()->getFlashdata('error') ?>

                    </div>

                <?php endif; ?>

                <form action="<?= site_url('login') ?>" method="post">

                    <?= csrf_field() ?>

                    <div class="mb-3">

                        <label class="form-label">
                            Username
                        </label>

                        <input
                            type="text"
                            name="username"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-4">

                        <label class="form-label">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            required>

                    </div>

                    <button
                        class="btn btn-primary w-100">

                        Login

                    </button>

                </form>

            </div>

        </div>

    </div>
</div>

<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>

</body>

</html>