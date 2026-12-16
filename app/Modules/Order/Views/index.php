<?= $this->extend('App\Modules\Shared\Views\layouts\main') ?>

<?= $this->section('title') ?>
Order
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Order
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?= csrf_field() ?>

<link rel="stylesheet" href="<?= base_url('assets/css/order.css') ?>">

<div class="page-header">

    <div>

        <h1 class="content-title">
            Order
        </h1>

        <p class="content-subtitle">
            Kelola pekerjaan dan pesanan Bilal Print
        </p>

    </div>

    <div class="page-header-action">

        <a
            href="<?= site_url('order/create') ?>"
            class="btn-primary-custom"
        >
            + Buat Order
        </a>

    </div>

</div>


<?php

$settingRows = [];
$layoutRows  = [];

foreach ($adminWorkRows ?? [] as $row) {

    if (($row['production_status'] ?? '') === 'Setting Gambar') {

        $settingRows[] = $row;

    }

    if (($row['production_status'] ?? '') === 'Layout') {

        $layoutRows[] = $row;

    }

}

$orderRows = $orderRows ?? [];

?>


<div class="order-page">


    <!-- ===================================================== -->
    <!-- PEKERJAAN ADMIN -->
    <!-- ===================================================== -->

    <section class="order-section admin-work-section">

        <div class="order-section-header">

            <div>

                <h2>
                    Pekerjaan Admin
                </h2>

                <p>
                    Pekerjaan yang perlu diselesaikan sebelum masuk produksi
                </p>

            </div>


            <?php if (count($adminWorkRows ?? []) > 0): ?>

                <div class="admin-work-total">

                    <?= count($adminWorkRows) ?>

                    pekerjaan

                </div>

            <?php endif; ?>

        </div>


        <!-- ================================================= -->
        <!-- SETTING GAMBAR -->
        <!-- ================================================= -->

        <div class="admin-work-group">

            <div class="admin-group-header">

                <strong>
                    Setting Gambar
                </strong>

                <span>
                    <?= count($settingRows) ?>
                </span>

            </div>


            <?php if (!empty($settingRows)): ?>

                <div class="order-table-wrap">

                    <table class="order-table">

                        <thead>

                            <tr>

                                <th>No</th>

                                <th>Tanggal</th>

                                <th>Konsumen</th>

                                <th>Nama Cetakan</th>

                                <th>Jumlah</th>

                                <th>Aksi</th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php foreach ($settingRows as $index => $row): ?>

                                <tr>

                                    <td class="order-number">

                                        <?= str_pad(
                                            $index + 1,
                                            2,
                                            '0',
                                            STR_PAD_LEFT
                                        ) ?>

                                    </td>


                                    <td>

                                        <?php if (!empty($row['order_date'])): ?>

                                            <?= date(
                                                'd/m/Y',
                                                strtotime($row['order_date'])
                                            ) ?>

                                        <?php else: ?>

                                            -

                                        <?php endif; ?>

                                    </td>


                                    <td class="customer-name">

                                        <?= esc(
                                            $row['customer'] ?? '-'
                                        ) ?>

                                    </td>


                                    <!-- ================================= -->
                                    <!-- NAMA CETAKAN + PREVIEW -->
                                    <!-- ================================= -->

                                    <td class="print-name">

                                        <?php if (!empty($row['detail']['nama_cetakan'])): ?>

                                            <span class="print-name-hover">

                                                <?= esc(
                                                    $row['detail']['nama_cetakan']
                                                ) ?>


                                                <?php if (!empty($row['detail']['preview_image'])): ?>

                                                    <span class="preview-tooltip">

                                                        <img
                                                            src="<?= base_url(
                                                                'uploads/order_previews/' .
                                                                $row['detail']['preview_image']
                                                            ) ?>"
                                                            alt="Preview cetakan"
                                                        >

                                                    </span>

                                                <?php endif; ?>

                                            </span>

                                        <?php else: ?>

                                            -

                                        <?php endif; ?>

                                    </td>


                                    <td>

                                        <?= esc(
                                            $row['detail']['jumlah_cetak']
                                            ?? 0
                                        ) ?>

                                        cetak

                                    </td>


                                    <td>

                                        <div class="order-actions">

                                            <button
                                                type="button"
                                                class="btn-checklist btn-finish-setting"
                                                data-order-id="<?= esc($row['order_id']) ?>"
                                            >
                                                Selesai Setting
                                            </button>


                                            <a
                                                href="<?= site_url(
                                                    'order/detail/' .
                                                    $row['order_id']
                                                ) ?>"
                                                class="btn-detail"
                                            >
                                                Detail
                                            </a>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="order-empty">

                    Tidak ada pekerjaan Setting Gambar.

                </div>

            <?php endif; ?>

        </div>


        <!-- ================================================= -->
        <!-- LAYOUT -->
        <!-- ================================================= -->

        <div class="admin-work-group">

            <div class="admin-group-header">

                <strong>
                    Layout
                </strong>

                <span>
                    <?= count($layoutRows) ?>
                </span>

            </div>


            <?php if (!empty($layoutRows)): ?>

                <div class="order-table-wrap">

                    <table class="order-table">

                        <thead>

                            <tr>

                                <th>No</th>

                                <th>Tanggal</th>

                                <th>Konsumen</th>

                                <th>Nama Cetakan</th>

                                <th>Jumlah</th>

                                <th>Aksi</th>

                            </tr>

                        </thead>


                        <tbody>

                            <?php foreach ($layoutRows as $index => $row): ?>

                                <tr>

                                    <td class="order-number">

                                        <?= str_pad(
                                            $index + 1,
                                            2,
                                            '0',
                                            STR_PAD_LEFT
                                        ) ?>

                                    </td>


                                    <td>

                                        <?php if (!empty($row['order_date'])): ?>

                                            <?= date(
                                                'd/m/Y',
                                                strtotime($row['order_date'])
                                            ) ?>

                                        <?php else: ?>

                                            -

                                        <?php endif; ?>

                                    </td>


                                    <td class="customer-name">

                                        <?= esc(
                                            $row['customer'] ?? '-'
                                        ) ?>

                                    </td>


                                    <!-- ================================= -->
                                    <!-- NAMA CETAKAN + PREVIEW -->
                                    <!-- ================================= -->

                                    <td class="print-name">

                                        <?php if (!empty($row['detail']['nama_cetakan'])): ?>

                                            <span class="print-name-hover">

                                                <?= esc(
                                                    $row['detail']['nama_cetakan']
                                                ) ?>


                                                <?php if (!empty($row['detail']['preview_image'])): ?>

                                                    <span class="preview-tooltip">

                                                        <img
                                                            src="<?= base_url(
                                                                'uploads/order_previews/' .
                                                                $row['detail']['preview_image']
                                                            ) ?>"
                                                            alt="Preview cetakan"
                                                        >

                                                    </span>

                                                <?php endif; ?>

                                            </span>

                                        <?php else: ?>

                                            -

                                        <?php endif; ?>

                                    </td>


                                    <td>

                                        <?= esc(
                                            $row['detail']['jumlah_cetak']
                                            ?? 0
                                        ) ?>

                                        cetak

                                    </td>


                                    <td>

                                        <div class="order-actions">

                                            <button
                                                type="button"
                                                class="btn-checklist btn-open-dtf-detail"
                                                data-order-id="<?= esc($row['order_id']) ?>"
                                                data-catatan="<?= esc($row['catatan'] ?? '') ?>"
                                            >
                                                Isi Detail DTF
                                            </button>


                                            <a
                                                href="<?= site_url(
                                                    'order/detail/' .
                                                    $row['order_id']
                                                ) ?>"
                                                class="btn-detail"
                                            >
                                                Detail
                                            </a>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="order-empty">

                    Tidak ada pekerjaan Layout.

                </div>

            <?php endif; ?>

        </div>

    </section>


    <!-- ===================================================== -->
    <!-- LIST ORDER -->
    <!-- ===================================================== -->

    <section class="order-section list-order-section">

        <div class="order-section-header">

            <div>

                <h2>
                    List Order
                </h2>

                <p>
                    Order yang sudah mencapai PDF READY dan masuk proses produksi
                </p>

            </div>


            <div class="list-order-total">

                <?= count($orderRows) ?>

                order

            </div>

        </div>


        <?php if (!empty($orderRows)): ?>

            <div class="order-table-card">

                <table class="order-table">

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Tanggal</th>

                            <th>Konsumen</th>

                            <th>Nama Cetakan</th>

                            <th>Jumlah Cetakan</th>

                            <th>Status Cetak</th>

                            <th>Status Pembayaran</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php foreach ($orderRows as $index => $row): ?>

                            <tr>

                                <td class="order-number">

                                    <?= str_pad(
                                        $index + 1,
                                        2,
                                        '0',
                                        STR_PAD_LEFT
                                    ) ?>

                                </td>


                                <td>

                                    <?php if (!empty($row['order_date'])): ?>

                                        <?= date(
                                            'd/m/Y',
                                            strtotime($row['order_date'])
                                        ) ?>

                                    <?php else: ?>

                                        -

                                    <?php endif; ?>

                                </td>


                                <td class="customer-name">

                                    <?= esc(
                                        $row['customer'] ?? '-'
                                    ) ?>

                                </td>


                                <!-- ================================= -->
                                <!-- NAMA CETAKAN + PREVIEW -->
                                <!-- ================================= -->

                                <td class="print-name">

                                    <?php if (!empty($row['detail']['nama_cetakan'])): ?>

                                        <span class="print-name-hover">

                                            <?= esc(
                                                $row['detail']['nama_cetakan']
                                            ) ?>


                                            <?php if (!empty($row['detail']['preview_image'])): ?>

                                                <span class="preview-tooltip">

                                                    <img
                                                        src="<?= base_url(
                                                            'uploads/order_previews/' .
                                                            $row['detail']['preview_image']
                                                        ) ?>"
                                                        alt="Preview cetakan"
                                                    >

                                                </span>

                                            <?php endif; ?>

                                        </span>

                                    <?php else: ?>

                                        -

                                    <?php endif; ?>

                                </td>


                                <td>

                                    <?= esc(
                                        $row['detail']['jumlah_cetak']
                                        ?? 0
                                    ) ?>

                                    cetak

                                </td>


                                <td>

                                    <span class="status-badge">

                                        <?= esc(
                                            $row['production_status']
                                            ?? '-'
                                        ) ?>

                                    </span>


                                    <?php if (
                                        !empty($row['detail']['mesin_id']) &&
                                        !empty($row['detail']['nomor_antrian']) &&
                                        !empty($row['detail']['nama_mesin'])
                                    ): ?>

                                        <div class="queue-info">

                                            <?= esc(
                                                $row['detail']['nama_mesin']
                                            ) ?>

                                            - No.

                                            <?= esc(
                                                $row['detail']['nomor_antrian']
                                            ) ?>

                                        </div>

                                    <?php endif; ?>

                                </td>


                                <td>

                                    <span class="payment-badge">

                                        <?= esc(
                                            $row['payment_status']
                                            ?? '-'
                                        ) ?>

                                    </span>

                                </td>


                                <td>

                                    <div class="order-actions">


                                        <?php if (
                                            ($row['production_status'] ?? '') === 'PDF READY'
                                        ): ?>

                                            <button
                                                type="button"
                                                class="btn-checklist btn-finish-pdf"
                                                data-order-id="<?= esc($row['order_id']) ?>"
                                                data-detail-id="<?= esc($row['detail_id']) ?>"
                                            >
                                                Selesai PDF
                                            </button>

                                        <?php endif; ?>


                                        <?php if (
                                            ($row['production_status'] ?? '') === 'TIFF READY' &&
                                            empty($row['detail']['mesin_id']) &&
                                            empty($row['detail']['nomor_antrian'])
                                        ): ?>

                                            <button
                                                type="button"
                                                class="btn-checklist btn-assign-queue"
                                                data-detail-id="<?= esc($row['detail_id']) ?>"
                                                data-customer="<?= esc($row['customer'] ?? '-') ?>"
                                                data-nama-cetakan="<?= esc($row['detail']['nama_cetakan'] ?? '-') ?>"
                                            >
                                                Pilih Mesin
                                            </button>

                                        <?php endif; ?>


                                        <a
                                            href="<?= site_url(
                                                'order/detail/' .
                                                $row['order_id']
                                            ) ?>"
                                            class="btn-detail"
                                        >
                                            Detail
                                        </a>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="order-table-card">

                <div class="order-empty list-empty">

                    <strong>
                        Belum ada order di List Order
                    </strong>

                    <span>
                        Order akan muncul setelah mencapai PDF READY.
                    </span>

                </div>

            </div>

        <?php endif; ?>

    </section>

</div>


<!-- ===================================================== -->
<!-- DTF DETAIL MODAL -->
<!-- ===================================================== -->

<div
    class="modal fade"
    id="dtfDetailModal"
    tabindex="-1"
    aria-hidden="true"
>

    <div class="modal-dialog modal-xl modal-dialog-scrollable">

        <div class="modal-content">


            <div class="modal-header">

                <h5 class="modal-title">
                    Detail Cetakan DTF
                </h5>


                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>

            </div>


            <div class="modal-body">

                <input
                    type="hidden"
                    id="dtfOrderId"
                >


                <!-- Catatan Order -->

                <div class="mb-4">

                    <label class="form-label fw-bold">
                        Catatan Order / Referensi
                    </label>


                    <textarea
                        id="dtfOrderCatatan"
                        class="form-control"
                        rows="3"
                        readonly
                    ></textarea>

                </div>


                <hr>


                <!-- Container Cetakan -->

                <div id="dtfDetailsContainer"></div>


                <!-- Tambah Cetakan -->

                <div class="mt-3">

                    <button
                        type="button"
                        class="btn btn-outline-primary"
                        id="btnAddDtfDetail"
                    >

                        <i class="bi bi-plus-lg"></i>

                        Tambah Cetakan

                    </button>

                </div>

            </div>


            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    Batal
                </button>


                <button
                    type="button"
                    class="btn btn-primary"
                    id="btnSaveDtfDetails"
                >
                    Simpan &amp; PDF READY
                </button>

            </div>

        </div>

    </div>

</div>


<script>

window.masterJasa = <?= json_encode(
    $masterJasa ?? [],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
) ?>;

</script>


<script>

document.addEventListener('DOMContentLoaded', function () {


    // =====================================================
    // DATA MASTER JASA
    // =====================================================

    const masterJasa =
        window.masterJasa || [];


    // =====================================================
    // SETTING GAMBAR → LAYOUT
    // =====================================================

    document.querySelectorAll('.btn-finish-setting')
        .forEach(function (button) {

            button.addEventListener('click', function () {

                const orderId =
                    this.getAttribute('data-order-id');


                document.body.classList.add(
                    'queue-modal-open'
                );


                Swal.fire({

                    icon: 'question',

                    title: 'Selesai Setting Gambar?',

                    text:
                        'Order akan dipindahkan ke tahap Layout.',

                    showCancelButton: true,

                    confirmButtonText:
                        'Ya, lanjut Layout',

                    cancelButtonText:
                        'Batal',

                    didClose: function () {

                        document.body.classList.remove(
                            'queue-modal-open'
                        );

                    }

                }).then(function (result) {

                    if (!result.isConfirmed) {
                        return;
                    }


                    const csrfInput =
                        document.querySelector(
                            'input[name="csrf_test_name"]'
                        );


                    fetch(
                        '<?= site_url('order/production-status/update') ?>',
                        {

                            method: 'POST',

                            headers: {

                                'Content-Type':
                                    'application/x-www-form-urlencoded',

                                'X-Requested-With':
                                    'XMLHttpRequest'

                            },

                            body:
                                'order_id=' +
                                encodeURIComponent(orderId) +

                                '&status_produksi=layout' +

                                '&csrf_test_name=' +
                                encodeURIComponent(
                                    csrfInput
                                        ? csrfInput.value
                                        : ''
                                )

                        }
                    )

                    .then(function (response) {

                        return response.json();

                    })

                    .then(function (data) {

                        if (data.success) {

                            Swal.fire({

                                icon: 'success',

                                title: 'Berhasil',

                                text:
                                    'Order masuk ke tahap Layout.',

                                timer: 1200,

                                showConfirmButton: false

                            }).then(function () {

                                window.location.reload();

                            });

                        } else {

                            Swal.fire({

                                icon: 'error',

                                title: 'Gagal',

                                text:
                                    data.message ||
                                    'Gagal mengubah status produksi.'

                            });

                        }

                    })

                    .catch(function (error) {

                        console.error(error);

                        Swal.fire({

                            icon: 'error',

                            title: 'Error',

                            text:
                                'Terjadi kesalahan saat menghubungi server.'

                        });

                    });

                });

            });

        });


    // =====================================================
    // PDF READY → TIFF READY
    // =====================================================

    document.querySelectorAll('.btn-finish-pdf')
        .forEach(function (button) {

            button.addEventListener('click', function () {

                const orderId =
                    this.getAttribute('data-order-id');


                const detailId =
                    this.getAttribute('data-detail-id');


                if (!detailId || detailId === '0') {

                    Swal.fire({

                        icon: 'warning',

                        title: 'Detail cetakan tidak valid',

                        text:
                            'Detail cetakan untuk order ini tidak ditemukan.'

                    });

                    return;

                }


                document.body.classList.add(
                    'queue-modal-open'
                );


                Swal.fire({

                    icon: 'question',

                    title: 'Selesai PDF?',

                    text:
                        'Detail cetakan akan dipindahkan ke tahap TIFF READY.',

                    showCancelButton: true,

                    confirmButtonText:
                        'Ya, lanjut TIFF READY',

                    cancelButtonText:
                        'Batal',

                    didClose: function () {

                        document.body.classList.remove(
                            'queue-modal-open'
                        );

                    }

                }).then(function (result) {

                    if (!result.isConfirmed) {
                        return;
                    }


                    const csrfInput =
                        document.querySelector(
                            'input[name="csrf_test_name"]'
                        );


                    fetch(
                        '<?= site_url('order/production-status/update') ?>',
                        {

                            method: 'POST',

                            headers: {

                                'Content-Type':
                                    'application/x-www-form-urlencoded',

                                'X-Requested-With':
                                    'XMLHttpRequest'

                            },

                            body:
                                'order_id=' +
                                encodeURIComponent(orderId) +

                                '&detail_id=' +
                                encodeURIComponent(detailId) +

                                '&status_produksi=tiff_ready' +

                                '&csrf_test_name=' +
                                encodeURIComponent(
                                    csrfInput
                                        ? csrfInput.value
                                        : ''
                                )

                        }
                    )

                    .then(function (response) {

                        return response.json();

                    })

                    .then(function (data) {

                        if (data.success) {

                            Swal.fire({

                                icon: 'success',

                                title: 'Berhasil',

                                text:
                                    'Detail cetakan masuk ke tahap TIFF READY.',

                                timer: 1200,

                                showConfirmButton: false

                            }).then(function () {

                                window.location.reload();

                            });

                        } else {

                            Swal.fire({

                                icon: 'error',

                                title: 'Gagal',

                                text:
                                    data.message ||
                                    'Gagal mengubah status produksi.'

                            });

                        }

                    })

                    .catch(function (error) {

                        console.error(error);

                        Swal.fire({

                            icon: 'error',

                            title: 'Error',

                            text:
                                'Terjadi kesalahan saat menghubungi server.'

                        });

                    });

                });

            });

        });


    // =====================================================
    // TIFF READY → PILIH MESIN + ASSIGN ANTRIAN
    // =====================================================

    document.querySelectorAll('.btn-assign-queue')
        .forEach(function (button) {

            button.addEventListener('click', function () {

                const detailId =
                    this.getAttribute('data-detail-id');


                const customer =
                    this.getAttribute('data-customer') || '-';


                const namaCetakan =
                    this.getAttribute('data-nama-cetakan') || '-';


                if (!detailId || detailId === '0') {

                    Swal.fire({

                        icon: 'warning',

                        title: 'Detail cetakan tidak valid',

                        text:
                            'Detail cetakan tidak ditemukan.'

                    });

                    return;

                }


                document.body.classList.add(
                    'queue-modal-open'
                );


                Swal.fire({

                    icon: 'question',

                    title: 'Pilih Mesin',

                    html:

                        '<div class="text-start">' +

                        '<div class="mb-2">' +

                        '<strong>Customer:</strong> ' +

                        escapeHtml(customer) +

                        '</div>' +

                        '<div class="mb-3">' +

                        '<strong>Cetakan:</strong> ' +

                        escapeHtml(namaCetakan) +

                        '</div>' +

                        '<select id="swal-machine-id" class="form-select">' +

                        '<option value="">Pilih mesin</option>' +

                        <?php foreach (($masterMesin ?? []) as $mesin): ?>

                            '<option value="<?= esc($mesin['id']) ?>">' +

                            '<?= esc($mesin['nama_mesin']) ?>' +

                            '</option>' +

                        <?php endforeach; ?>

                        '</select>' +

                        '</div>',

                    showCancelButton: true,

                    confirmButtonText:
                        'Assign Antrian',

                    cancelButtonText:
                        'Batal',


                    preConfirm: function () {

                        const machineElement =
                            document.getElementById(
                                'swal-machine-id'
                            );


                        const machineId =
                            machineElement
                                ? machineElement.value
                                : '';


                        if (!machineId) {

                            Swal.showValidationMessage(
                                'Mesin harus dipilih.'
                            );

                            return false;

                        }


                        return machineId;

                    },


                    didClose: function () {

                        document.body.classList.remove(
                            'queue-modal-open'
                        );

                    }

                }).then(function (result) {

                    if (!result.isConfirmed) {
                        return;
                    }


                    const machineId =
                        result.value;


                    const formData =
                        new FormData();


                    formData.append(
                        'detail_id',
                        detailId
                    );


                    formData.append(
                        'machine_id',
                        machineId
                    );


                    // =================================================
                    // CSRF
                    // =================================================

                    const csrfInput =
                        document.querySelector(
                            'input[name="csrf_test_name"]'
                        );


                    if (csrfInput) {

                        formData.append(
                            'csrf_test_name',
                            csrfInput.value
                        );

                    }


                    fetch(
                        '<?= site_url('order/assign-queue') ?>',
                        {

                            method: 'POST',

                            headers: {

                                'X-Requested-With':
                                    'XMLHttpRequest'

                            },

                            body:
                                formData

                        }
                    )

                    .then(function (response) {

                        return response.json();

                    })

                    .then(function (data) {

                        if (data.success) {

                            const queueData =
                                data.data || {};


                            const machineName =
                                queueData.nama_mesin ||
                                queueData.machine_name ||
                                'Mesin terpilih';


                            const queueNumber =
                                queueData.nomor_antrian ||
                                '-';


                            Swal.fire({

                                icon: 'success',

                                title: 'Antrian Berhasil',

                                html:

                                    '<div>' +

                                    escapeHtml(machineName) +

                                    '</div>' +

                                    '<div class="fs-3 fw-bold mt-2">' +

                                    'Antrian ' +

                                    escapeHtml(queueNumber) +

                                    '</div>',

                                confirmButtonText:
                                    'OK'

                            }).then(function () {

                                window.location.reload();

                            });

                        } else {

                            Swal.fire({

                                icon: 'error',

                                title: 'Gagal',

                                text:
                                    data.message ||
                                    'Gagal memberikan nomor antrian.'

                            });

                        }

                    })

                    .catch(function (error) {

                        console.error(error);

                        Swal.fire({

                            icon: 'error',

                            title: 'Error',

                            text:
                                'Terjadi kesalahan saat memberikan nomor antrian.'

                        });

                    });

                });

            });

        });


    // =====================================================
    // ELEMENT MODAL
    // =====================================================

    const dtfModalElement =
        document.getElementById(
            'dtfDetailModal'
        );


    if (!dtfModalElement) {
        return;
    }


    const dtfModal =
        new bootstrap.Modal(
            dtfModalElement
        );


    dtfModalElement.addEventListener(
        'hidden.bs.modal',
        function () {

            document.body.classList.remove(
                'queue-modal-open'
            );

        }
    );


    const dtfOrderId =
        document.getElementById(
            'dtfOrderId'
        );


    const dtfOrderCatatan =
        document.getElementById(
            'dtfOrderCatatan'
        );


    const dtfDetailsContainer =
        document.getElementById(
            'dtfDetailsContainer'
        );


    const btnAddDtfDetail =
        document.getElementById(
            'btnAddDtfDetail'
        );


    const btnSaveDtfDetails =
        document.getElementById(
            'btnSaveDtfDetails'
        );


    // =====================================================
    // FORMAT ANGKA
    // =====================================================

    function formatDecimal(value) {

        const number =
            parseFloat(
                String(value)
                    .replace(',', '.')
            ) || 0;


        if (Number.isInteger(number)) {

            return String(number);

        }


        return number
            .toFixed(2)
            .replace(/0+$/, '')
            .replace(/\.$/, '')
            .replace('.', ',');

    }


    // =====================================================
    // OPTION MASTER JASA
    // =====================================================

    function getMasterJasaOptions() {

        let html = `
            <option value="">
                Pilih jasa
            </option>
        `;


        masterJasa.forEach(function (jasa) {

            html += `

                <option
                    value="${jasa.id}"
                    data-harga="${jasa.harga ?? 0}"
                >
                    ${escapeHtml(jasa.nama_jasa ?? '-')}
                </option>

            `;

        });


        return html;

    }


    // =====================================================
    // ESCAPE HTML
    // =====================================================

    function escapeHtml(value) {

        return String(value ?? '')

            .replace(/&/g, '&amp;')

            .replace(/</g, '&lt;')

            .replace(/>/g, '&gt;')

            .replace(/"/g, '&quot;')

            .replace(/'/g, '&#039;');

    }


    // =====================================================
    // BUAT BARIS JASA
    // =====================================================

    function createJasaRow() {

        const jasaRow =
            document.createElement('div');


        jasaRow.className =
            'dtf-jasa-row row g-2 mb-2';


        jasaRow.innerHTML = `

            <div class="col-md-6">

                <select
                    class="form-select jasa-master"
                >

                    ${getMasterJasaOptions()}

                </select>

            </div>


            <div class="col-md-3">

                <input
                    type="number"
                    class="form-control jasa-jumlah"
                    min="1"
                    value="1"
                >

            </div>


            <div class="col-md-3">

                <button
                    type="button"
                    class="btn btn-outline-danger btn-remove-jasa w-100"
                >
                    Hapus
                </button>

            </div>

        `;


        return jasaRow;

    }


    // =====================================================
    // BUAT BARIS DETAIL DTF
    // =====================================================

    function createDtfDetailRow(number) {

        const row =
            document.createElement('div');


        row.className =
            'dtf-detail-row border rounded p-3 mb-3';


        row.innerHTML = `

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h6 class="mb-0 fw-bold">
                    Cetakan ${number}
                </h6>


                <button
                    type="button"
                    class="btn btn-sm btn-outline-danger btn-remove-dtf-detail"
                >
                    Hapus Cetakan
                </button>

            </div>


            <div class="row g-3">


                <div class="col-md-6">

                    <label class="form-label">
                        Nama Cetakan
                    </label>


                    <input
                        type="text"
                        class="form-control dtf-nama-cetakan"
                        placeholder="Nama file / nama cetakan"
                    >

                </div>


                <div class="col-md-2">

                    <label class="form-label">
                        Layout (m)
                    </label>


                    <input
                        type="text"
                        class="form-control dtf-layout"
                        inputmode="decimal"
                        placeholder="0"
                    >

                </div>


                <div class="col-md-2">

                    <label class="form-label">
                        Jumlah
                    </label>


                    <input
                        type="number"
                        class="form-control dtf-jumlah-cetak"
                        min="1"
                        placeholder="0"
                    >

                </div>


                <div class="col-md-2">

                    <label class="form-label">
                        Total Cetak (m)
                    </label>


                    <input
                        type="text"
                        class="form-control dtf-total-cetak"
                        value="0"
                        readonly
                    >

                </div>


                <div class="col-md-3">

                    <label class="form-label">
                        Status Cetakan
                    </label>


                    <select
                        class="form-select dtf-status-cetakan"
                    >

                        <option value="normal">
                            Normal
                        </option>

                        <option value="urgent">
                            Urgent
                        </option>

                    </select>

                </div>


                <div class="col-md-9">

                    <label class="form-label">
                        Catatan Cetakan
                    </label>


                    <input
                        type="text"
                        class="form-control dtf-catatan"
                        placeholder="Catatan khusus cetakan ini"
                    >

                </div>


                <!-- ======================================= -->
                <!-- PREVIEW SCREENSHOT -->
                <!-- ======================================= -->

                <div class="col-12">

                    <label class="form-label">
                        Preview Screenshot
                    </label>


                    <div
                        class="dtf-preview-paste border rounded p-3 text-center"
                        tabindex="0"
                        style="min-height: 120px; cursor: pointer;"
                    >

                        <div class="text-muted dtf-preview-placeholder">

                            Paste screenshot di sini dengan
                            <strong>Ctrl + V</strong>

                        </div>


                        <img
                            src=""
                            class="dtf-preview-image img-fluid d-none"
                            style="max-height: 300px;"
                            alt="Preview cetakan"
                        >

                    </div>

                </div>


            </div>


            <hr class="my-3">


            <div>

                <div class="d-flex justify-content-between align-items-center mb-2">

                    <strong>
                        Jasa
                    </strong>


                    <button
                        type="button"
                        class="btn btn-sm btn-outline-primary btn-add-jasa"
                    >
                        + Tambah Jasa
                    </button>

                </div>


                <div class="dtf-jasa-container"></div>

            </div>

        `;


        return row;

    }


    // =====================================================
    // PASTE SCREENSHOT
    // =====================================================

    document.addEventListener(
        'paste',
        function (event) {

            const items =
                event.clipboardData
                    ? event.clipboardData.items
                    : [];


            if (!items || items.length === 0) {
                return;
            }


            const activeElement =
                document.activeElement;


            if (!activeElement) {
                return;
            }


            const row =
                activeElement.closest(
                    '.dtf-detail-row'
                );


            if (!row) {
                return;
            }


            const previewBox =
                row.querySelector(
                    '.dtf-preview-paste'
                );


            const previewImage =
                row.querySelector(
                    '.dtf-preview-image'
                );


            const placeholder =
                row.querySelector(
                    '.dtf-preview-placeholder'
                );


            if (!previewBox || !previewImage) {
                return;
            }


            for (
                let i = 0;
                i < items.length;
                i++
            ) {

                const item =
                    items[i];


                if (
                    !item.type.startsWith(
                        'image/'
                    )
                ) {

                    continue;

                }


                const blob =
                    item.getAsFile();


                if (!blob) {
                    continue;
                }


                // =========================================
                // PREVIEW SEMENTARA DI BROWSER
                // =========================================

                const imageUrl =
                    URL.createObjectURL(blob);


                previewImage.src =
                    imageUrl;


                previewImage.classList.remove(
                    'd-none'
                );


                if (placeholder) {

                    placeholder.classList.add(
                        'd-none'
                    );

                }


                previewBox.dataset.previewFile =
                    'screenshot.png';


                previewBox._previewBlob =
                    blob;


                // =========================================
                // KONVERSI BLOB → DATA URL
                // =========================================

                previewBox._previewDataPromise =
                    blobToDataUrl(blob);


                previewBox._previewDataPromise
                    .then(function (dataUrl) {

                        previewBox.dataset.previewData =
                            dataUrl;

                    })
                    .catch(function (error) {

                        console.error(
                            'Gagal membaca preview:',
                            error
                        );

                        previewBox.dataset.previewData =
                            '';

                    });


                event.preventDefault();

                break;

            }

        }
    );


    // =====================================================
    // BLOB → DATA URL
    // =====================================================

    function blobToDataUrl(blob) {

        return new Promise(function (
            resolve,
            reject
        ) {

            const reader =
                new FileReader();


            reader.onload =
                function (event) {

                    resolve(
                        event.target.result
                    );

                };


            reader.onerror =
                function (error) {

                    reject(error);

                };


            reader.readAsDataURL(
                blob
            );

        });

    }


    // =====================================================
    // SUPAYA KOTAK PREVIEW MENJADI TARGET PASTE
    // =====================================================

    dtfDetailsContainer.addEventListener(
        'click',
        function (event) {

            const previewBox =
                event.target.closest(
                    '.dtf-preview-paste'
                );


            if (previewBox) {

                previewBox.focus();

            }

        }
    );


    // =====================================================
    // RENUMBER CETAKAN
    // =====================================================

    function renumberDtfDetails() {

        const rows =
            dtfDetailsContainer.querySelectorAll(
                '.dtf-detail-row'
            );


        rows.forEach(function (row, index) {

            const title =
                row.querySelector('h6');


            if (title) {

                title.textContent =
                    'Cetakan ' + (index + 1);

            }

        });

    }


    // =====================================================
    // HITUNG TOTAL CETAK
    // =====================================================

    function calculateTotal(row) {

        const layoutInput =
            row.querySelector(
                '.dtf-layout'
            );


        const jumlahInput =
            row.querySelector(
                '.dtf-jumlah-cetak'
            );


        const totalInput =
            row.querySelector(
                '.dtf-total-cetak'
            );


        const layout =
            parseFloat(
                String(layoutInput.value)
                    .replace(',', '.')
            ) || 0;


        const jumlah =
            parseInt(
                jumlahInput.value
            ) || 0;


        const total =
            layout * jumlah;


        totalInput.value =
            formatDecimal(total);

    }


    // =====================================================
    // BUKA MODAL
    // =====================================================

    document.querySelectorAll(
        '.btn-open-dtf-detail'
    )
    .forEach(function (button) {

        button.addEventListener(
            'click',
            function () {

                const orderId =
                    this.getAttribute(
                        'data-order-id'
                    ) || '';


                const catatan =
                    this.getAttribute(
                        'data-catatan'
                    ) || '';


                dtfOrderId.value =
                    orderId;


                dtfOrderCatatan.value =
                    catatan || '-';


                dtfDetailsContainer.innerHTML =
                    '';


                dtfDetailsContainer.appendChild(
                    createDtfDetailRow(1)
                );


                document.body.classList.add(
                    'queue-modal-open'
                );


                dtfModal.show();

            }
        );

    });


    // =====================================================
    // TAMBAH CETAKAN
    // =====================================================

    if (btnAddDtfDetail) {

        btnAddDtfDetail.addEventListener(
            'click',
            function () {

                const number =
                    dtfDetailsContainer
                        .querySelectorAll(
                            '.dtf-detail-row'
                        ).length + 1;


                dtfDetailsContainer.appendChild(
                    createDtfDetailRow(number)
                );

            }
        );

    }


    // =====================================================
    // EVENT INPUT
    // =====================================================

    dtfDetailsContainer.addEventListener(
        'input',
        function (event) {

            if (

                event.target.classList.contains(
                    'dtf-layout'
                )

                ||

                event.target.classList.contains(
                    'dtf-jumlah-cetak'
                )

            ) {

                const row =
                    event.target.closest(
                        '.dtf-detail-row'
                    );


                if (row) {

                    calculateTotal(row);

                }

            }

        }
    );


    // =====================================================
    // EVENT CLICK
    // =====================================================

    dtfDetailsContainer.addEventListener(
        'click',
        function (event) {


            // ---------------------------------------------
            // HAPUS CETAKAN
            // ---------------------------------------------

            if (

                event.target.classList.contains(
                    'btn-remove-dtf-detail'
                )

            ) {

                const rows =
                    dtfDetailsContainer.querySelectorAll(
                        '.dtf-detail-row'
                    );


                if (rows.length <= 1) {

                    Swal.fire({

                        icon: 'warning',

                        title: 'Tidak dapat dihapus',

                        text:
                            'Minimal harus ada 1 detail cetakan.'

                    });

                    return;

                }


                const row =
                    event.target.closest(
                        '.dtf-detail-row'
                    );


                if (row) {

                    row.remove();

                }


                renumberDtfDetails();

            }


            // ---------------------------------------------
            // TAMBAH JASA
            // ---------------------------------------------

            if (

                event.target.classList.contains(
                    'btn-add-jasa'
                )

            ) {

                const detailRow =
                    event.target.closest(
                        '.dtf-detail-row'
                    );


                if (!detailRow) {
                    return;
                }


                const jasaContainer =
                    detailRow.querySelector(
                        '.dtf-jasa-container'
                    );


                jasaContainer.appendChild(
                    createJasaRow()
                );

            }


            // ---------------------------------------------
            // HAPUS JASA
            // ---------------------------------------------

            if (

                event.target.classList.contains(
                    'btn-remove-jasa'
                )

            ) {

                const jasaRow =
                    event.target.closest(
                        '.dtf-jasa-row'
                    );


                if (jasaRow) {

                    jasaRow.remove();

                }

            }

        }
    );


    // =====================================================
    // SIMPAN SEMUA DETAIL DTF
    // =====================================================

    if (btnSaveDtfDetails) {

        btnSaveDtfDetails.addEventListener(
            'click',
            async function () {


                const orderId =
                    dtfOrderId.value;


                const rows =
                    dtfDetailsContainer.querySelectorAll(
                        '.dtf-detail-row'
                    );


                if (!orderId) {

                    Swal.fire({

                        icon: 'error',

                        title: 'Error',

                        text:
                            'Order ID tidak ditemukan.'

                    });

                    return;

                }


                if (rows.length === 0) {

                    Swal.fire({

                        icon: 'warning',

                        title: 'Detail belum ada',

                        text:
                            'Minimal harus ada 1 detail cetakan.'

                    });

                    return;

                }


                // =================================================
                // TUNGGU SEMUA PREVIEW SELESAI DIKONVERSI
                // =================================================

                const previewPromises = [];


                rows.forEach(function (row) {

                    const previewBox =
                        row.querySelector(
                            '.dtf-preview-paste'
                        );


                    if (
                        previewBox &&
                        previewBox._previewDataPromise
                    ) {

                        previewPromises.push(
                            previewBox._previewDataPromise
                        );

                    }

                });


                if (previewPromises.length > 0) {

                    await Promise.all(
                        previewPromises
                    );

                }


                // =================================================
                // SUSUN DETAIL
                // =================================================

                const details = [];

                let validationError = null;


                /*
                 * Pakai for...of supaya bisa menggunakan
                 * await dengan aman jika sewaktu-waktu
                 * ada proses asynchronous lain.
                 */
                for (
                    let index = 0;
                    index < rows.length;
                    index++
                ) {

                    const row =
                        rows[index];


                    if (validationError) {
                        break;
                    }


                    const namaInput =
                        row.querySelector(
                            '.dtf-nama-cetakan'
                        );


                    const layoutInput =
                        row.querySelector(
                            '.dtf-layout'
                        );


                    const jumlahInput =
                        row.querySelector(
                            '.dtf-jumlah-cetak'
                        );


                    const statusInput =
                        row.querySelector(
                            '.dtf-status-cetakan'
                        );


                    const catatanInput =
                        row.querySelector(
                            '.dtf-catatan'
                        );


                    const nama =
                        namaInput
                            ? namaInput.value.trim()
                            : '';


                    const layout =
                        layoutInput
                            ? layoutInput.value.trim()
                            : '';


                    const jumlah =
                        jumlahInput
                            ? jumlahInput.value
                            : '';


                    const status =
                        statusInput
                            ? statusInput.value
                            : 'normal';


                    const catatan =
                        catatanInput
                            ? catatanInput.value.trim()
                            : '';


                    // =================================================
                    // VALIDASI NAMA
                    // =================================================

                    if (!nama) {

                        validationError =
                            'Nama cetakan pada Cetakan ' +
                            (index + 1) +
                            ' wajib diisi.';

                        break;

                    }


                    // =================================================
                    // VALIDASI LAYOUT
                    // =================================================

                    if (!layout) {

                        validationError =
                            'Layout pada Cetakan ' +
                            (index + 1) +
                            ' wajib diisi.';

                        break;

                    }


                    const layoutNumber =
                        parseFloat(
                            layout.replace(',', '.')
                        );


                    if (
                        isNaN(layoutNumber) ||
                        layoutNumber <= 0
                    ) {

                        validationError =
                            'Layout pada Cetakan ' +
                            (index + 1) +
                            ' harus lebih dari 0.';

                        break;

                    }


                    // =================================================
                    // VALIDASI JUMLAH
                    // =================================================

                    if (
                        !jumlah ||
                        parseInt(jumlah) < 1
                    ) {

                        validationError =
                            'Jumlah cetak pada Cetakan ' +
                            (index + 1) +
                            ' minimal 1.';

                        break;

                    }


                    // =================================================
                    // JASA
                    // =================================================

                    const jasa = [];


                    const jasaRows =
                        row.querySelectorAll(
                            '.dtf-jasa-row'
                        );


                    for (
                        let jasaIndex = 0;
                        jasaIndex < jasaRows.length;
                        jasaIndex++
                    ) {

                        const jasaRow =
                            jasaRows[jasaIndex];


                        const masterJasaInput =
                            jasaRow.querySelector(
                                '.jasa-master'
                            );


                        const jumlahJasaInput =
                            jasaRow.querySelector(
                                '.jasa-jumlah'
                            );


                        const masterJasaId =
                            masterJasaInput
                                ? masterJasaInput.value
                                : '';


                        const jumlahJasa =
                            jumlahJasaInput
                                ? jumlahJasaInput.value
                                : '';


                        if (
                            !masterJasaId ||
                            parseInt(jumlahJasa) < 1
                        ) {

                            validationError =
                                'Jasa pada Cetakan ' +
                                (index + 1) +
                                ' belum lengkap.';

                            break;

                        }


                        jasa.push({

                            master_jasa_id:
                                parseInt(
                                    masterJasaId
                                ),

                            jumlah:
                                parseInt(
                                    jumlahJasa
                                )

                        });

                    }


                    if (validationError) {
                        break;
                    }


                    // =================================================
                    // AMBIL PREVIEW
                    // =================================================

                    const previewBox =
                        row.querySelector(
                            '.dtf-preview-paste'
                        );


                    let previewImage =
                        '';


                    if (previewBox) {

                        /*
                         * Kalau ada Promise, gunakan hasil
                         * Promise yang sudah kita tunggu.
                         */
                        if (
                            previewBox._previewDataPromise
                        ) {

                            previewImage =
                                await previewBox
                                    ._previewDataPromise;

                        } else {

                            /*
                             * Fallback jika dataset sudah terisi.
                             */
                            previewImage =
                                previewBox.dataset
                                    .previewData || '';

                        }

                    }


                    // =================================================
                    // PUSH DETAIL
                    // =================================================

                    details.push({

                        nama_cetakan:
                            nama,

                        layout:
                            layout,

                        jumlah_cetak:
                            parseInt(jumlah),

                        status_cetakan:
                            status,

                        catatan:
                            catatan,

                        preview_image:
                            previewImage,

                        jasa:
                            jasa

                    });

                }


                // =================================================
                // HASIL VALIDASI
                // =================================================

                if (validationError) {

                    Swal.fire({

                        icon: 'warning',

                        title: 'Data belum lengkap',

                        text:
                            validationError

                    });

                    return;

                }


                // =================================================
                // PASTIKAN DETAIL TERBENTUK
                // =================================================

                if (details.length === 0) {

                    Swal.fire({

                        icon: 'warning',

                        title: 'Detail belum ada',

                        text:
                            'Minimal harus ada 1 detail cetakan.'

                    });

                    return;

                }


                // =================================================
                // CONFIRM
                // =================================================

                document.body.classList.add(
                    'queue-modal-open'
                );


                Swal.fire({

                    icon: 'question',

                    title: 'Simpan Detail DTF?',

                    text:
                        'Semua detail cetakan akan disimpan dan order masuk PDF READY.',

                    showCancelButton: true,

                    confirmButtonText:
                        'Ya, Simpan',

                    cancelButtonText:
                        'Batal',

                    didClose: function () {

                        document.body.classList.remove(
                            'queue-modal-open'
                        );

                    }

                }).then(function (result) {

                    if (!result.isConfirmed) {
                        return;
                    }


                    const formData =
                        new FormData();


                    formData.append(
                        'order_id',
                        orderId
                    );


                    formData.append(
                        'details',
                        JSON.stringify(details)
                    );


                    // =================================================
                    // CSRF
                    // =================================================

                    const csrfInput =
                        document.querySelector(
                            'input[name="csrf_test_name"]'
                        );


                    if (csrfInput) {

                        formData.append(
                            'csrf_test_name',
                            csrfInput.value
                        );

                    }


                    fetch(
                        '<?= site_url('order/dtf-details/save') ?>',
                        {

                            method: 'POST',

                            headers: {

                                'X-Requested-With':
                                    'XMLHttpRequest'

                            },

                            body:
                                formData

                        }
                    )

                    .then(function (response) {

                        return response.json();

                    })

                    .then(function (data) {

                        if (data.success) {

                            Swal.fire({

                                icon: 'success',

                                title: 'Berhasil',

                                text:
                                    data.message ||
                                    'Detail DTF berhasil disimpan.',

                                timer: 1500,

                                showConfirmButton: false

                            }).then(function () {

                                window.location.reload();

                            });

                        } else {

                            Swal.fire({

                                icon: 'error',

                                title: 'Gagal',

                                text:
                                    data.message ||
                                    'Gagal menyimpan detail DTF.'

                            });

                        }

                    })

                    .catch(function (error) {

                        console.error(error);

                        Swal.fire({

                            icon: 'error',

                            title: 'Error',

                            text:
                                'Terjadi kesalahan saat menghubungi server.'

                        });

                    });

                });

            }
        );

    }

});

</script>


<?= $this->endSection() ?>