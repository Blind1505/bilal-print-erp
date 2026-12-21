<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $this->renderSection('title') ?: 'ERP Bilal Print' ?></title>

    <script>
        (function () {
            try {
                const savedTheme = localStorage.getItem('bilal-erp-theme');
                document.documentElement.setAttribute('data-theme', savedTheme === 'light' ? 'light' : 'dark');
            } catch (error) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>

    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">

    <?= $this->renderSection('styles') ?>
</head>

<body>

    <div class="erp-wrapper">

        <?= $this->include('App\Modules\Shared\Views\partials\sidebar') ?>

        <div class="erp-main">

            <?= $this->include('App\Modules\Shared\Views\partials\navbar') ?>

            <main class="erp-content">
                <?= $this->renderSection('content') ?>
            </main>

            <?= $this->include('App\Modules\Shared\Views\partials\footer') ?>

        </div>

    </div>
    <script src="<?= base_url('assets/js/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/lucide.min.js') ?>"></script>
    
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <script src="<?= base_url('assets/js/sweetalert2.all.min.js') ?>"></script>

    <?= $this->renderSection('scripts') ?>

</body>

</html>