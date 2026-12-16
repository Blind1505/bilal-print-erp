<?= $this->extend('App\Modules\Shared\Views\layouts\main') ?>

<?= $this->section('title') ?>
Ubah Harga Jasa
<?= $this->endSection() ?>

<?= $this->section('page_title') ?>
Ubah Harga Jasa
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<div class="page-header">

    <div>

        <h1 class="content-title">
            Ubah Harga Jasa
        </h1>

        <p class="content-subtitle">
            Buat harga baru tanpa mengubah histori harga sebelumnya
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
                Harga saat ini:
                <strong>
                    Rp <?= number_format(
                        $jasa['harga'],
                        0,
                        ',',
                        '.'
                    ) ?>
                </strong>
            </p>

        </div>

    </div>


    <div style="padding: 24px;">

        <?php if (session()->getFlashdata('error')) : ?>

            <div class="alert alert-danger">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>

        <?php endif; ?>


        <form
            action="<?= site_url(
                'master-jasa/change-price/' . $jasa['id']
            ) ?>"
            method="post"
        >

            <?= csrf_field() ?>


            <div class="row g-3">

                <div class="col-md-6">

                    <label class="form-label">
                        Nama Jasa
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        value="<?= esc($jasa['nama_jasa']) ?>"
                        readonly
                    >

                </div>


                <div class="col-md-6">

                    <label class="form-label">
                        Harga Baru
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            Rp
                        </span>

                        <input
                            type="number"
                            name="harga"
                            class="form-control"
                            min="0"
                            step="1"
                            placeholder="Masukkan harga baru"
                            required
                        >

                    </div>

                </div>

            </div>


            <div class="alert alert-warning mt-4">

                Harga lama tidak akan dihapus.
                Sistem akan menonaktifkan harga lama dan membuat
                record harga baru.

            </div>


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
                    Simpan Harga Baru
                </button>

            </div>

        </form>

    </div>

</div>

<?= $this->endSection() ?>