
<?= $this->extend('App\\Modules\\Shared\\Views\\layouts\\main') ?>

<?= $this->section('title') ?>Master Gudang<?= $this->endSection() ?>
<?= $this->section('page_title') ?>Master Gudang<?= $this->endSection() ?>

<?= $this->section('content') ?>

<?php
$iconOptions = [
    'package' => 'Package',
    'boxes' => 'Boxes',
    'box' => 'Box',
    'layers' => 'Layers',
    'archive' => 'Archive',
    'container' => 'Container',
    'cylinder' => 'Cylinder',
    'droplet' => 'Droplet',
    'paintbrush' => 'Paintbrush',
    'printer' => 'Printer',
    'scissors' => 'Scissors',
    'wrench' => 'Wrench',
    'settings' => 'Settings',
    'cog' => 'Cog',
    'hammer' => 'Hammer',
    'plug' => 'Plug',
    'cable' => 'Cable',
    'disc' => 'Disc',
    'shopping-bag' => 'Shopping Bag',
    'shopping-basket' => 'Shopping Basket',
    'clipboard-list' => 'Clipboard List',
    'warehouse' => 'Warehouse',
    'recycle' => 'Recycle',
    'tag' => 'Tag',
    'zap' => 'Zap',
];

$categoryIcon = old('icon') ?: 'package';
$materialIcon = old('icon') ?: 'box';
?>

<div class="page-header">
    <div>
        <h1 class="content-title">Master Gudang</h1>
        <p class="content-subtitle">Kelola kategori dan bahan inventaris Bilal Print.</p>
    </div>
</div>

<?php if ($message = session()->getFlashdata('success')) : ?>
    <div class="alert alert-success"><?= esc($message) ?></div>
<?php endif; ?>

<?php if ($message = session()->getFlashdata('error')) : ?>
    <div class="alert alert-danger"><?= esc($message) ?></div>
<?php endif; ?>

<!-- FORM TAMBAH KATEGORI -->
<div class="order-table-card p-3 mt-3">
    <h2 class="mb-3">Tambah Kategori</h2>

    <form method="post" action="<?= site_url('gudang/master/category') ?>">
        <?= csrf_field() ?>

        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label for="nama_kategori" class="form-label">Nama Kategori</label>
                <input
                    id="nama_kategori"
                    name="nama_kategori"
                    class="form-control"
                    maxlength="100"
                    placeholder="Contoh: Bahan Baku DTF"
                    value="<?= esc(old('nama_kategori') ?? '') ?>"
                    required
                >
            </div>

            <div class="col-md-3">
                <label for="category_icon" class="form-label">Glyph Kategori</label>
                <select id="category_icon" name="icon" class="form-select" required>
                    <?php foreach ($iconOptions as $icon => $label) : ?>
                        <option value="<?= esc($icon) ?>" <?= $categoryIcon === $icon ? 'selected' : '' ?>>
                            <?= esc($label) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2">
                <div class="form-label">Preview</div>
               <div
    id="category_icon_preview"
    class="form-control d-flex align-items-center gap-2"
>
    <span id="category_icon_label">
        <?= esc($iconOptions[$categoryIcon] ?? 'Package') ?>
    </span>
</div>
            </div>

            <div class="col-md-3">
                <button class="btn-primary-custom w-100" type="submit">
                    + Tambah Kategori
                </button>
            </div>
        </div>
    </form>
</div>

<!-- DAFTAR KATEGORI -->
<div class="row g-3 mt-1">
    <div class="col-12">
        <div class="order-table-card p-3 inventory-master-table-card">
            <div class="table-header mb-3">
                <div>
                    <h2>Kategori Bahan</h2>
                    <p>Kelompokkan inventaris toko. Pilih kategori untuk melihat daftar bahannya.</p>
                </div>
                <div class="table-total"><?= count($categories) ?> Kategori</div>
            </div>

            <div class="table-responsive">
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>Nama Kategori</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!$categories) : ?>
                        <tr>
                            <td colspan="3" class="text-center py-3">Belum ada kategori.</td>
                        </tr>
                    <?php else : ?>
                        <?php foreach ($categories as $category) : ?>
                            <tr>
                                <td>
                                    <a
                                        href="<?= site_url('gudang/master?category_id=' . $category['id']) ?>"
                                        class="inventory-category-link d-inline-flex align-items-center gap-2 <?= $selectedCategory && (int) $selectedCategory['id'] === (int) $category['id'] ? 'fw-bold' : '' ?>"
                                    >
                                        <i data-lucide="<?= esc($category['icon'] ?? 'package') ?>"></i>
                                        <?= esc($category['nama_kategori']) ?>
                                    </a>
                                </td>

                                <td>
                                    <span class="status-badge <?= $category['status'] === 'aktif' ? 'status-finished' : 'status-waiting' ?>">
                                        <?= esc(ucfirst($category['status'])) ?>
                                    </span>
                                </td>

                                <td>
                                    <form
                                        method="post"
                                        action="<?= site_url('gudang/master/category/toggle/' . $category['id']) ?>"
                                        onsubmit="return confirm('Ubah status kategori ini?')"
                                    >
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-outline-secondary" type="submit">
                                            <?= $category['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' ?>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- DAFTAR BAHAN -->
    <div class="col-12">
        <div class="order-table-card p-3 inventory-master-table-card">

            <?php if ($selectedCategory) : ?>

                <div class="table-header mb-3">
                    <div>
                        <h2 class="d-flex align-items-center gap-2">
                            <i data-lucide="<?= esc($selectedCategory['icon'] ?? 'package') ?>"></i>
                            <?= esc($selectedCategory['nama_kategori']) ?>
                        </h2>
                        <p>Daftar bahan dalam kategori ini.</p>
                    </div>
                    <div class="table-total"><?= count($materials) ?> Bahan</div>
                </div>

                <?php if ($selectedCategory['status'] === 'aktif') : ?>

                    <!-- FORM TAMBAH BAHAN -->
                    <form method="post" action="<?= site_url('gudang/master/material') ?>" class="mb-4">
                        <?= csrf_field() ?>

                        <input
                            type="hidden"
                            name="category_id"
                            value="<?= (int) $selectedCategory['id'] ?>"
                        >

                        <div class="row g-2 align-items-end">
                            <div class="col-md-3">
                                <label class="form-label" for="nama_bahan">Nama Bahan</label>
                                <input
                                    id="nama_bahan"
                                    name="nama_bahan"
                                    class="form-control"
                                    maxlength="100"
                                    placeholder="Contoh: Pet DTF"
                                    value="<?= esc(old('nama_bahan') ?? '') ?>"
                                    required
                                >
                            </div>

                            <div class="col-md-2">
                                <label class="form-label" for="satuan">Satuan</label>
                                <input
                                    id="satuan"
                                    name="satuan"
                                    class="form-control"
                                    maxlength="30"
                                    placeholder="Contoh: Roll"
                                    value="<?= esc(old('satuan') ?? '') ?>"
                                    required
                                >
                            </div>

                            <div class="col-md-2">
                                <label class="form-label" for="stok_minimum">Stok Minimum</label>
                                <input
                                    id="stok_minimum"
                                    name="stok_minimum"
                                    type="number"
                                    class="form-control"
                                    min="0"
                                    step="1"
                                    value="<?= esc(old('stok_minimum') ?? '0') ?>"
                                    required
                                >
                            </div>

                            <div class="col-md-2">
                                <label class="form-label" for="material_icon">Glyph Bahan</label>
                                <select id="material_icon" name="icon" class="form-select" required>
                                    <?php foreach ($iconOptions as $icon => $label) : ?>
                                        <option value="<?= esc($icon) ?>" <?= $materialIcon === $icon ? 'selected' : '' ?>>
                                            <?= esc($label) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-md-1">
                                <div class="form-label">Preview</div>
                                <div
    id="material_icon_preview"
    class="form-control d-flex justify-content-center align-items-center"
>
</div>
                            </div>

                            <div class="col-md-2">
                                <button class="btn-primary-custom w-100" type="submit">
                                    + Tambah Bahan
                                </button>
                            </div>
                        </div>
                    </form>

                <?php else : ?>
                    <div class="alert alert-warning mb-3">
                        Kategori nonaktif. Aktifkan kategori untuk menambah atau mengaktifkan bahan.
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="order-table">
                        <thead>
                            <tr>
                                <th>Nama Bahan</th>
                                <th>Satuan</th>
                                <th>Stok Minimum</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!$materials) : ?>
                            <tr>
                                <td colspan="5" class="text-center py-3">
                                    Belum ada bahan di kategori ini.
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($materials as $material) : ?>
                                <tr>
                                    <td>
                                        <strong class="d-inline-flex align-items-center gap-2">
                                            <i data-lucide="<?= esc($material['icon'] ?? 'box') ?>"></i>
                                            <?= esc($material['nama_bahan']) ?>
                                        </strong>
                                    </td>

                                    <td><?= esc($material['satuan']) ?></td>

                                    <td>
                                        <?= number_format((int) ($material['stok_minimum'] ?? 0), 0, ',', '.') ?>
                                        <?= esc($material['satuan']) ?>
                                    </td>

                                    <td>
                                        <span class="status-badge <?= $material['status'] === 'aktif' ? 'status-finished' : 'status-waiting' ?>">
                                            <?= esc(ucfirst($material['status'])) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <form
                                            method="post"
                                            action="<?= site_url('gudang/master/material/toggle/' . $material['id']) ?>"
                                            onsubmit="return confirm('Ubah status bahan ini?')"
                                        >
                                            <?= csrf_field() ?>
                                            <input
                                                type="hidden"
                                                name="category_id"
                                                value="<?= (int) $selectedCategory['id'] ?>"
                                            >
                                            <button
                                                class="btn btn-sm btn-outline-secondary"
                                                type="submit"
                                                <?= $selectedCategory['status'] !== 'aktif' ? 'disabled' : '' ?>
                                            >
                                                <?= $material['status'] === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' ?>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            <?php else : ?>

                <div class="text-center py-5">
                    <h2>Pilih Kategori</h2>
                    <p class="text-muted mb-0">
                        Pilih kategori di atas untuk melihat dan menambahkan bahan.
                    </p>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>

<script>

document.addEventListener('DOMContentLoaded', function () {
    const iconOptions = <?= json_encode($iconOptions) ?>;

    function updateIconPreview(selectId, previewId, labelId = null) {
        const select = document.getElementById(selectId);
        const preview = document.getElementById(previewId);
        const label = labelId
            ? document.getElementById(labelId)
            : null;

        if (!select || !preview) return;

        function render() {
            const icon = select.value;

            // Buat elemen icon baru di dalam wadah preview
            preview.replaceChildren();

            const iconElement = document.createElement('i');
            iconElement.setAttribute('data-lucide', icon);

            preview.appendChild(iconElement);

            if (label) {
                label.textContent = iconOptions[icon] || icon;
            }

            if (window.lucide) {
                window.lucide.createIcons();
            }
        }

        select.addEventListener('change', render);
        render();
    }

    updateIconPreview(
        'category_icon',
        'category_icon_preview',
        'category_icon_label'
    );

    updateIconPreview(
        'material_icon',
        'material_icon_preview'
    );

    if (window.lucide) {
        window.lucide.createIcons();
    }
});

</script>

<?= $this->endSection() ?>
