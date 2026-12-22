<?= $this->extend('App\Modules\Shared\Views\layouts\main') ?>

<?= $this->section('title') ?>
Master Jasa
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Master Jasa
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="page-header">

    <div>

        <h1 class="content-title">
            Master Jasa
        </h1>

        <p class="content-subtitle">
            Kelola daftar jasa dan harga jasa Bilal Print
        </p>

    </div>

    <div class="page-header-action">

        <a
            href="<?= site_url('master-jasa/create') ?>"
            class="btn-primary-custom"
        >
            + Tambah Jasa
        </a>

    </div>

</div>


<!-- =========================================
     FLASH MESSAGE
========================================= -->

<?php if (session()->getFlashdata('success')) : ?>

    <div class="alert alert-success">
        <?= esc(session()->getFlashdata('success')) ?>
    </div>

<?php endif; ?>


<?php if (session()->getFlashdata('error')) : ?>

    <div class="alert alert-danger">
        <?= esc(session()->getFlashdata('error')) ?>
    </div>

<?php endif; ?>


<!-- =========================================
     MASTER JASA TABLE
========================================= -->

<div class="order-table-card master-jasa-table-card">

    <div class="table-header">

        <div>

            <h2>
                Daftar Jasa
            </h2>

            <p>
                Seluruh data jasa dan riwayat harga
            </p>

        </div>

        <div class="table-total">
            <?= count($jasa) ?> Data
        </div>

    </div>


    <div class="table-responsive">

        <table class="order-table">

            <thead>

                <tr>

                    <th width="60">
                        No
                    </th>

                    <th>
                        Nama Jasa
                    </th>

                    <th>
                        Harga
                    </th>

                    <th>
                        Status
                    </th>

                    <th width="220">
                        Aksi
                    </th>

                </tr>

            </thead>


            <tbody>

                <?php if (empty($jasa)) : ?>

                    <tr>

                        <td
                            colspan="5"
                            class="text-center py-4"
                        >
                            Belum ada data jasa.
                        </td>

                    </tr>

                <?php else : ?>

                    <?php foreach ($jasa as $index => $item) : ?>

                        <tr>

                            <td>
                                <?= $index + 1 ?>
                            </td>


                            <td>

                                <div class="customer-name">
                                    <?= esc($item['nama_jasa']) ?>
                                </div>

                            </td>


                            <td>

                                <strong>
                                    Rp <?= number_format(
                                        $item['harga'],
                                        0,
                                        ',',
                                        '.'
                                    ) ?>
                                </strong>

                            </td>


                            <td>

                                <?php if ($item['status'] === 'aktif') : ?>

                                    <span class="status-badge status-finished">
                                        Aktif
                                    </span>

                                <?php else : ?>

                                    <span class="status-badge status-waiting">
                                        Nonaktif
                                    </span>

                                <?php endif; ?>

                            </td>


                            <td>

                                <?php if ($item['status'] === 'aktif') : ?>

                                    <a
                                        href="<?= site_url(
                                            'master-jasa/edit-price/' . $item['id']
                                        ) ?>"
                                        class="table-action"
                                    >
                                        Ubah Harga
                                    </a>


                                    <a
                                        href="<?= site_url(
                                            'master-jasa/history/' . $item['id']
                                        ) ?>"
                                        class="table-action"
                                    >
                                        Riwayat
                                    </a>


                                    <form
                                        action="<?= site_url(
                                            'master-jasa/deactivate/' . $item['id']
                                        ) ?>"
                                        method="post"
                                        style="display: inline;"
                                    >

                                        <?= csrf_field() ?>

                                        <button
                                            type="submit"
                                            class="table-action"
                                            style="
                                                border: none;
                                                background: none;
                                                padding: 0;
                                            "
                                        >
                                            Nonaktifkan
                                        </button>

                                    </form>

                                <?php else : ?>

                                    <a
                                        href="<?= site_url(
                                            'master-jasa/history/' . $item['id']
                                        ) ?>"
                                        class="table-action"
                                    >
                                        Riwayat
                                    </a>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?= $this->endSection() ?>