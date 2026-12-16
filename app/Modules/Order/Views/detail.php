<?= $this->extend('App\Modules\Shared\Views\layouts\main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Detail Order</h4>
            <div class="text-muted">
                Order #<?= esc($order['id']) ?>
            </div>
        </div>

        <a href="<?= site_url('order') ?>" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <!-- ========================= -->
    <!-- INFORMASI ORDER -->
    <!-- ========================= -->

    <div class="card mb-4">
        <div class="card-header">
            <strong>Informasi Order</strong>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="text-muted">No. Order</label>
                    <div class="fw-bold">
                        #<?= esc($order['id']) ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Tanggal Order</label>
                    <div>
                        <?= esc($order['order_date']) ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Customer</label>
                    <div class="fw-bold">
                        <?= esc($customer['nama'] ?? '-') ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">No. HP</label>
                    <div>
                        <?= esc($customer['no_hp'] ?? '-') ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Jenis Order</label>
                    <div>
                        <?= esc(strtoupper($order['order_type'])) ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Channel</label>
                    <div>
                        <?= esc(strtoupper($order['channel'])) ?>
                    </div>
                </div>

                <?php if (!empty($order['external_order_id'])): ?>

                    <div class="col-md-6 mb-3">
                        <label class="text-muted">ID Order Eksternal</label>
                        <div>
                            <?= esc($order['external_order_id']) ?>
                        </div>
                    </div>

                <?php endif; ?>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Status Order</label>
                    <div>
                        <?= esc($order['order_status']) ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Status Pembayaran</label>
                    <div>
                        <?= esc($order['payment_status']) ?>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted">Status Penyerahan</label>
                    <div>
                        <?= esc($order['handover_status']) ?>
                    </div>
                </div>

                <?php if (!empty($order['catatan'])): ?>

                    <div class="col-12 mb-3">
                        <label class="text-muted">Catatan</label>
                        <div>
                            <?= nl2br(esc($order['catatan'])) ?>
                        </div>
                    </div>

                <?php endif; ?>

            </div>

        </div>
    </div>


    <!-- ========================= -->
    <!-- DETAIL DTF -->
    <!-- ========================= -->

    <?php if ($order['order_type'] === 'dtf'): ?>

        <div class="card">

            <div class="card-header">
                <strong>Detail Cetakan DTF</strong>
            </div>

            <div class="card-body">

                <?php if (empty($dtfDetails)): ?>

                    <div class="alert alert-warning mb-0">
                        Belum ada detail cetakan DTF.
                    </div>

                <?php else: ?>

                    <?php foreach ($dtfDetails as $index => $detail): ?>

                        <div class="border rounded p-3 mb-4">

                            <div class="d-flex justify-content-between align-items-center mb-3">

                                <h5 class="mb-0">
                                    Cetakan <?= $index + 1 ?>
                                </h5>

                                <span class="badge bg-secondary">
                                    <?= esc(ucfirst($detail['status_cetakan'])) ?>
                                </span>

                            </div>

                            <div class="row">

                                <div class="col-md-6 mb-3">
                                    <label class="text-muted">
                                        Nama Cetakan
                                    </label>

                                    <div class="fw-bold">
                                        <?= esc($detail['nama_cetakan']) ?>
                                    </div>
                                </div>

                                <div class="col-md-2 mb-3">
                                    <label class="text-muted">
                                        Layout
                                    </label>

                                    <div>
                                        <?= rtrim(
                                            rtrim(
                                                number_format(
                                                    (float) $detail['layout'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ),
                                                '0'
                                            ),
                                            ','
                                        ) ?>
                                    </div>
                                </div>

                                <div class="col-md-2 mb-3">
                                    <label class="text-muted">
                                        Jumlah
                                    </label>

                                    <div>
                                        <?= esc($detail['jumlah_cetak']) ?>
                                    </div>
                                </div>

                                <div class="col-md-2 mb-3">
                                    <label class="text-muted">
                                        Total Cetak
                                    </label>

                                    <div class="fw-bold">
                                        <?= rtrim(
                                            rtrim(
                                                number_format(
                                                    (float) $detail['total_cetak'],
                                                    2,
                                                    ',',
                                                    '.'
                                                ),
                                                '0'
                                            ),
                                            ','
                                        ) ?>
                                    </div>
                                </div>

                            </div>


                            <!-- ========================= -->
                            <!-- JASA -->
                            <!-- ========================= -->

                            <div class="mt-2">

                                <h6 class="mb-3">
                                    Jasa
                                </h6>

                                <?php if (empty($detail['jasa_list'])): ?>

                                    <div class="text-muted">
                                        Tidak ada jasa.
                                    </div>

                                <?php else: ?>

                                    <div class="table-responsive">

                                        <table class="table table-sm table-bordered align-middle">

                                            <thead>
                                                <tr>
                                                    <th>Jasa</th>
                                                    <th width="120">Jumlah</th>
                                                    <th width="160">Harga</th>
                                                    <th width="160">Total</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                <?php foreach ($detail['jasa_list'] as $jasa): ?>

                                                    <tr>

                                                        <td>
                                                            <?= esc($jasa['nama_jasa']) ?>
                                                        </td>

                                                        <td>
                                                            <?= esc($jasa['jumlah']) ?>
                                                        </td>

                                                        <td>
                                                            Rp <?= number_format(
                                                                (float) $jasa['harga'],
                                                                0,
                                                                ',',
                                                                '.'
                                                            ) ?>
                                                        </td>

                                                        <td class="fw-bold">
                                                            Rp <?= number_format(
                                                                (float) $jasa['total'],
                                                                0,
                                                                ',',
                                                                '.'
                                                            ) ?>
                                                        </td>

                                                    </tr>

                                                <?php endforeach; ?>

                                            </tbody>

                                        </table>

                                    </div>

                                <?php endif; ?>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </div>

    <?php endif; ?>

</div>

<?= $this->endSection() ?>