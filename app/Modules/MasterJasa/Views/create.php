<?= $this->extend('App\Modules\Shared\Views\layouts\main') ?>

<?= $this->section('title') ?>
Tambah Jasa
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Tambah Jasa
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="page-header">

    <div>

        <h1 class="content-title">
            Tambah Jasa
        </h1>

        <p class="content-subtitle">
            Tambahkan jasa baru ke Master Jasa
        </p>

    </div>

</div>


<div class="order-table-card">

    <div class="table-header">

        <div>

            <h2>
                Informasi Jasa
            </h2>

            <p>
                Masukkan nama dan harga jasa
            </p>

        </div>

    </div>


    <div style="padding: 24px;">

        <?php if (session()->getFlashdata('error')) : ?>

            <div class="alert alert-danger">

                <?= esc(
                    session()->getFlashdata('error')
                ) ?>

            </div>

        <?php endif; ?>


        <form
            action="<?= site_url('master-jasa/store') ?>"
            method="post"
        >

            <?= csrf_field() ?>


            <div class="row g-3">

                <!-- NAMA JASA -->

                <div class="col-md-6">

                    <label class="form-label">
                        Nama Jasa
                    </label>

                    <input
                        type="text"
                        name="nama_jasa"
                        class="form-control"
                        placeholder="Contoh: Setting Gambar"
                        value="<?= old('nama_jasa') ?>"
                        required
                    >

                </div>


                <!-- HARGA -->

                <div class="col-md-6">

                    <label class="form-label">
                        Harga
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            Rp
                        </span>

                        <input
                            type="number"
                            name="harga"
                            class="form-control"
                            placeholder="5000"
                            min="0"
                            step="1"
                            value="<?= old('harga') ?>"
                            required
                        >

                    </div>

                </div>

            </div>


            <!-- BUTTON -->

            <div class="d-flex justify-content-end gap-2 mt-4">

                <a
                    href="<?= site_url('master-jasa') ?>"
                    class="btn btn-secondary"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Simpan Jasa
                </button>

            </div>

        </form>

    </div>

</div>

<?= $this->endSection() ?>