<?= $this->extend('App\Modules\Shared\Views\layouts\main') ?>

<?= $this->section('title') ?>
Riwayat Harga Jasa
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Riwayat Harga Jasa
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="page-header">

    <div>

        <h1 class="content-title">
            Riwayat Harga
        </h1>

        <p class="content-subtitle">
            Riwayat perubahan harga jasa
        </p>

    </div>

</div>


<div class="order-table-card">

    <div class="table-header">

        <div>

            <h2>
                <?= esc($jasa['nama_jasa']) ?>
            </h2>

            <p>
                Seluruh histori harga jasa
            </p>

        </div>

        <div>

            <a
                href="<?= site_url('master-jasa') ?>"
                class="btn btn-secondary"
            >
                Kembali
            </a>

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
                        Harga
                    </th>

                    <th>
                        Status
                    </th>

                    <th>
                        Dibuat
                    </th>

                </tr>

            </thead>


            <tbody>

                <?php if (empty($history)) : ?>

                    <tr>

                        <td
                            colspan="4"
                            class="text-center py-4"
                        >
                            Belum ada riwayat harga.
                        </td>

                    </tr>

                <?php else : ?>

                    <?php foreach ($history as $index => $item) : ?>

                        <tr>

                            <td>
                                <?= $index + 1 ?>
                            </td>


                            <td>

                                <strong>
                                    Rp <?= number_format(
                                        (float) $item['harga'],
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

                                <?= esc(
                                    $item['created_at'] ?? '-'
                                ) ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?= $this->endSection() ?>