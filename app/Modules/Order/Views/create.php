<?= $this->extend('App\Modules\Shared\Views\layouts\main') ?>

<?= $this->section('title') ?>
Buat Order
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Buat Order
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="page-header">

    <div>
        <h1 class="content-title">Buat Order</h1>

        <p class="content-subtitle">
            Buat pesanan baru Bilal Print
        </p>
    </div>

</div>


<div class="order-table-card">

    <div class="table-header">

        <div>
            <h2>Informasi Order</h2>

            <p>
                Form pembuatan order baru
            </p>
        </div>

    </div>


    <div style="padding: 24px;">

        <form
            action="<?= site_url('order/store') ?>"
            method="POST"
            id="order-form"
        >

            <?= csrf_field() ?>


            <!-- =========================================
                 INFORMASI ORDER
            ========================================== -->

            <div class="row g-3">


               <!-- CUSTOMER -->

<div class="col-md-6">

    <label class="form-label">
        Customer
    </label>

    <select
        name="customer_id"
        id="customer-select"
        class="form-select"
    >

        <option value="">
            -- Pilih Customer --
        </option>

        <?php foreach ($customers as $customer): ?>

            <option value="<?= $customer['id'] ?>">
                <?= esc($customer['nama']) ?>
            </option>

        <?php endforeach; ?>

        <option value="new">
            + Customer Baru
        </option>

    </select>

</div>
<!-- CUSTOMER BARU -->

<div
    id="new-customer-form"
    class="col-12"
    style="display: none;"
>

    <div class="border rounded p-3">

        <div class="mb-3">

            <strong style="font-size: 14px;">
                Data Customer Baru
            </strong>

            <div
                class="text-muted"
                style="font-size: 12px;"
            >
                Customer belum terdaftar di sistem.
            </div>

        </div>


        <div class="row g-3">

            <!-- NAMA -->

            <div class="col-md-4">

                <label class="form-label">
                    Nama Customer
                </label>

                <input
                    type="text"
                    name="new_customer_name"
                    id="new-customer-name"
                    class="form-control"
                    placeholder="Nama customer"
                >

            </div>


            <!-- NO HP -->

            <div class="col-md-4">

                <label class="form-label">
                    No. HP
                </label>

                <input
                    type="text"
                    name="new_customer_phone"
                    id="new-customer-phone"
                    class="form-control"
                    placeholder="Contoh: 08123456789"
                >

            </div>


            <!-- ALAMAT -->

            <div class="col-md-4">

                <label class="form-label">
                    Alamat
                </label>

                <textarea
                    name="new_customer_address"
                    id="new-customer-address"
                    class="form-control"
                    rows="1"
                    placeholder="Alamat customer"
                ></textarea>

            </div>

        </div>

    </div>

</div>

                <!-- JENIS ORDER -->

                <div class="col-md-6">

                    <label class="form-label">
                        Jenis Order
                    </label>

                    <select
                        name="order_type"
                        class="form-select"
                    >

                        <option value="">
                            -- Pilih Jenis Order --
                        </option>

                        <option value="dtf">
                            CETAK DTF
                        </option>

                        <option value="kaos_polos">
                            KAOS POLOS
                        </option>

                        <option value="full_order">
                            FULL ORDER
                        </option>

                        <option value="kaos_anak">
                            KAOS ANAK
                        </option>

                        <option value="jogger">
                            JOGGER
                        </option>

                    </select>

                </div>


                <!-- CHANNEL ORDER -->

                <div class="col-md-6">

                    <label class="form-label">
                        Channel Order
                    </label>

                    <select
                        name="channel"
                        id="order-channel"
                        class="form-select"
                    >

                        <option value="offline">
                            Offline
                        </option>

                        <option value="shopee">
                            Shopee
                        </option>

                    </select>

                </div>


                <!-- NOMOR ORDER SHOPEE -->

                <div
                    class="col-md-6"
                    id="shopee-order-field"
                    style="display: none;"
                >

                    <label class="form-label">
                        Nomor Order Shopee
                    </label>

                    <input
                        type="text"
                        name="external_order_id"
                        class="form-control"
                        placeholder="Masukkan nomor order Shopee"
                    >

                </div>


                <!-- TANGGAL ORDER -->

                <div class="col-md-6">

                    <label class="form-label">
                        Tanggal Order
                    </label>

                    <input
                        type="date"
                        name="order_date"
                        class="form-control"
                        value="<?= date('Y-m-d') ?>"
                    >

                </div>


                <!-- CATATAN -->

                <div class="col-12">

                    <label class="form-label">
                        Catatan
                    </label>

                    <textarea
                        name="notes"
                        class="form-control"
                        rows="4"
                        placeholder="Tambahkan catatan order jika diperlukan..."
                    ></textarea>

                </div>

            </div>


            <!-- =========================================
                 DETAIL ORDER - CETAK DTF
            ========================================== -->

            <div
                id="dtf-detail"
                class="mt-4"
                style="display: none;"
            >

                <div class="border rounded">


                    <!-- HEADER DTF -->

                    <div class="p-3 border-bottom">

                        <h2
                            class="mb-1"
                            style="font-size: 16px;"
                        >
                            Detail Cetak DTF
                        </h2>

                        <p
                            class="mb-0 text-muted"
                            style="font-size: 12px;"
                        >
                            Masukkan detail setiap cetakan DTF.
                        </p>

                    </div>


                    <!-- ISI DTF -->

                    <div class="p-3">


                        <!-- ==============================
                             DETAIL CETAKAN
                        =============================== -->

                        <div>

                            <div
                                class="d-flex justify-content-between align-items-center mb-3"
                            >

                                <div>

                                    <strong style="font-size: 14px;">
                                        Detail Cetakan
                                    </strong>

                                    <div
                                        class="text-muted"
                                        style="font-size: 12px;"
                                    >
                                        Satu cetakan memiliki satu layout dan satu jumlah cetak.
                                    </div>

                                </div>


                                <button
                                    type="button"
                                    id="btn-tambah-dtf"
                                    class="btn btn-sm btn-primary"
                                >
                                    + Tambah Cetakan
                                </button>

                            </div>


                            <!-- LIST DETAIL CETAKAN -->

                            <div id="dtf-detail-list">


                                <!-- =================================
                                     DETAIL CETAKAN 1
                                ================================== -->

                                <div
                                class="dtf-row border rounded p-3 mb-3"
                                data-dtf-index="1"
                                data-jasa-index="0"
                                >


                                    <!-- HEADER DETAIL -->

                                    <div
                                        class="d-flex justify-content-between align-items-center mb-3"
                                    >

                                        <strong style="font-size: 14px;">
                                            Cetakan 1
                                        </strong>


                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-danger btn-hapus-dtf"
                                        >
                                            Hapus
                                        </button>

                                    </div>


                                    <!-- DATA CETAKAN -->

                                    <div class="row g-3">


                                        <!-- NAMA CETAKAN -->

                                        <div class="col-md-4">

                                            <label class="form-label">
                                                Nama Cetakan
                                            </label>

                                            <input
                                    type="text"
                                    name="dtf_nama_cetakan[]"
                                    class="form-control dtf-nama"
                                    placeholder="Contoh: Logo Depan"
                                    >

                                        </div>


                                        <!-- LAYOUT -->

                                        <div class="col-md-2">

                                            <label class="form-label">
                                                Layout (Meter)
                                            </label>

                                            <input type="text" name="dtf_layout[]" class="form-control dtf-layout" placeholder="0,00" inputmode="decimal">

                                        </div>


                                        <!-- JUMLAH -->

                                        <div class="col-md-2">

                                            <label class="form-label">
                                                Jumlah Cetak
                                            </label>

                                            <input
                                    type="number"
                                    name="dtf_jumlah_cetak[]"
                                    class="form-control dtf-jumlah"
                                    placeholder="0"
                                    min="1"
                                >

                                        </div>


                                        <!-- TOTAL -->

                                        <div class="col-md-2">

                                            <label class="form-label">
                                                Total Cetak (Meter)
                                            </label>

                                      <input
    type="text"
    name="dtf_total_cetak[]"
    class="form-control dtf-total"
    value="0"
    readonly
>

                                        </div>


                                        <!-- STATUS -->

                                        <div class="col-md-2">

                                            <label class="form-label">
                                                Status Cetakan
                                            </label>

                                            <select
                                                name="dtf_status_cetakan[]"
                                                class="form-select"
                                            >

                                                <option value="normal">
                                                    Normal
                                                </option>

                                                <option value="urgent">
                                                    Urgent
                                                </option>

                                            </select>

                                        </div>

                                    </div>

                                    <!-- =================================
     PREVIEW SCREENSHOT
================================== -->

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


                                    <!-- =================================
                                         TAMBAHAN BIAYA JASA
                                    ================================== -->

                                    <div class="mt-4 pt-3 border-top">


                                        <div
                                            class="d-flex justify-content-between align-items-center mb-2"
                                        >

                                            <div>

                                                <strong style="font-size: 13px;">
                                                    Tambahan Biaya Jasa
                                                </strong>

                                                <div
                                                    class="text-muted"
                                                    style="font-size: 12px;"
                                                >
                                                    Biaya tambahan berdasarkan pekerjaan file.
                                                </div>

                                            </div>


                                            <button
                                                type="button"
                                                class="btn btn-sm btn-outline-primary btn-tambah-jasa"
                                            >
                                                + Tambah Jasa
                                            </button>

                                        </div>


                                        <!-- LIST JASA -->

                                        <div class="table-responsive">

                                            <table
                                                class="table table-bordered align-middle mb-0"
                                            >

                                                <thead>

                                                    <tr>

                                                        <th>
                                                            Jasa
                                                        </th>

                                                        <th style="width: 18%;">
                                                            Jumlah
                                                        </th>

                                                        <th style="width: 20%;">
                                                            Harga Jasa
                                                        </th>

                                                        <th style="width: 20%;">
                                                            Total
                                                        </th>

                                                        <th style="width: 80px;">
                                                            Aksi
                                                        </th>

                                                    </tr>

                                                </thead>


                                                <tbody class="dtf-jasa-list">

                                                    <!-- BARIS JASA AKAN DITAMBAHKAN JS -->

                                                </tbody>

                                            </table>

                                        </div>

                                    </div>


                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- =========================================
                 TOMBOL
            ========================================== -->

            <div
                class="d-flex justify-content-end gap-2 mt-4"
            >

                <a
                    href="<?= site_url('order') ?>"
                    class="btn btn-secondary"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Simpan Order
                </button>

            </div>

        </form>

    </div>

</div>

<?= $this->endSection() ?>


<?= $this->section('scripts') ?>

<script>
    window.masterJasa = <?= json_encode($masterJasa ?? []) ?>;
</script>

<script src="<?= base_url('assets/js/order.js') ?>"></script>

<script>

$(document).ready(function () {

    /*
    |--------------------------------------------------------------------------
    | CHANNEL ORDER
    |--------------------------------------------------------------------------
    */

    $('#order-channel').on('change', function () {

        const channel = $(this).val();

        if (channel === 'shopee') {

            $('#shopee-order-field').show();

        } else {

            $('#shopee-order-field').hide();

            $('input[name="external_order_id"]').val('');

        }

    });
    /*
|--------------------------------------------------------------------------
| CUSTOMER
|--------------------------------------------------------------------------
*/

$('#customer-select').on('change', function () {

    const customer = $(this).val();

    if (customer === 'new') {

        $('#new-customer-form').show();

    } else {

        $('#new-customer-form').hide();

        $('#new-customer-name').val('');
        $('#new-customer-phone').val('');
        $('#new-customer-address').val('');

    }

});

});

</script>

<?= $this->endSection() ?>

