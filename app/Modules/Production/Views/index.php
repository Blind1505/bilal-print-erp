<?= $this->extend('App\Modules\Shared\Views\layouts\main') ?>

<?= $this->section('content') ?>
<?= csrf_field() ?>
<link rel="stylesheet" href="<?= base_url('assets/css/production.css') ?>">

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Production</h3>
            <div class="text-muted">
                Dashboard Operator DTF
            </div>
        </div>

        <div>
            <span class="badge bg-dark">
                <?= count($workRows) ?> Pekerjaan
            </span>
        </div>
    </div>
    
<?php
$weekly = $weeklySummary ?? [];

$weeklyFormatMeter = static function ($value) {
    return rtrim(
        rtrim(number_format((float) $value, 2, ',', '.'), '0'),
        ','
    );
};

$weeklyTotal = (float) ($weekly['total_order_meter'] ?? 0);
$weeklyPrinted = (float) ($weekly['total_printed_meter'] ?? 0);
$weeklyRemaining = (float) ($weekly['remaining_meter'] ?? 0);
$weeklyPercent = (float) ($weekly['progress_percent'] ?? 0);
?>

<div class="weekly-production mb-4">
    <div class="weekly-production-heading">
        <div>
            <div class="weekly-eyebrow">PRODUCTION ANALYTICS</div>
            <h5 class="mb-1">Rekap Produksi Mingguan</h5>
            <div class="weekly-subtitle">
                <?= esc($weekly['machine_name'] ?? '-') ?>
                <span class="mx-1">•</span>
                <?= date('d/m/Y', strtotime($weekly['start_date'] ?? date('Y-m-d'))) ?>
                –
                <?= date('d/m/Y', strtotime($weekly['end_date'] ?? date('Y-m-d'))) ?>
            </div>
        </div>
        <div class="weekly-live">
            <span></span> WEEKLY OVERVIEW
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="weekly-stat weekly-stat-cyan">
                <div class="weekly-stat-top">
                    <span>Total Pesanan</span>
                    <i class="bi bi-box-seam"></i>
                </div>
                <div class="weekly-stat-value">
                    <?= esc($weeklyFormatMeter($weeklyTotal)) ?>
                    <small>m</small>
                </div>
                <div class="weekly-stat-note">
                    Meter pesanan masuk minggu ini
                </div>
                <div class="weekly-stat-line"></div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4">
            <div class="weekly-stat weekly-stat-green">
                <div class="weekly-stat-top">
                    <span>Sudah Dicetak</span>
                    <i class="bi bi-check2-circle"></i>
                </div>
                <div class="weekly-stat-value">
                    <?= esc($weeklyFormatMeter($weeklyPrinted)) ?>
                    <small>m</small>
                </div>
                <div class="weekly-stat-note">
                    Meter dari sesi cetak yang selesai
                </div>
                <div class="weekly-stat-line"></div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4">
            <div class="weekly-stat weekly-stat-orange">
                <div class="weekly-stat-top">
                    <span>Sisa Pekerjaan</span>
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="weekly-stat-value">
                    <?= esc($weeklyFormatMeter($weeklyRemaining)) ?>
                    <small>m</small>
                </div>
                <div class="weekly-stat-note">
                    Meter yang masih perlu diselesaikan
                </div>
                <div class="weekly-stat-line"></div>
            </div>
        </div>
    </div>

    <div class="weekly-progress-panel">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                <div class="weekly-progress-title">Penyelesaian Mingguan</div>
                <div class="weekly-subtitle">Progres meter pesanan</div>
            </div>
            <div class="weekly-progress-value">
                <?= esc(number_format($weeklyPercent, 1, ',', '.')) ?>%
            </div>
        </div>

        <div
            class="progress weekly-progress-track"
            role="progressbar"
            aria-valuemin="0"
            aria-valuemax="100"
            aria-valuenow="<?= esc($weeklyPercent) ?>"
        >
            <div
                class="progress-bar weekly-progress-fill"
                style="width: <?= esc(min(100, max(0, $weeklyPercent))) ?>%"
            ></div>
        </div>

        <div class="weekly-progress-footer">
            <span><?= esc($weeklyFormatMeter($weeklyPrinted)) ?> m selesai</span>
            <span><?= esc($weeklyFormatMeter($weeklyTotal)) ?> m total</span>
        </div>
    </div>
</div>

    <div class="card shadow-sm border-0">

        <div class="card-header bg-white">
            <strong>PEKERJAAN OPERATOR</strong>
            
        </div>

        <div class="card-body p-0">

            <?php if (empty($workRows)): ?>

                <div class="text-center py-5 text-muted">
                    <div class="mb-2">
                        <i class="bi bi-printer fs-1"></i>
                    </div>

                    <h5>Belum ada pekerjaan</h5>

                    <div>
                        Pekerjaan yang sudah TIFF READY dari Admin
                        akan muncul di sini.
                    </div>
                </div>

            <?php else: ?>

                <div class="table-responsive production-table-wrapper">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
    <tr>
        <th style="width: 80px;">Antrian</th>
        <th style="width: 120px;">Tanggal</th>
        <th>Customer</th>
        <th>Nama Cetakan</th>
        <th>Layout</th>
        <th>Jumlah</th>
        <th>Total</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>
</thead>

                        <tbody>

                        <?php foreach ($workRows as $row): ?>

                           <tr>

    <!-- ANTRIAN -->
    <td>
        <?php if (!empty($row['nomor_antrian'])): ?>

            <span class="badge bg-primary fs-6">
                <?= esc($row['nomor_antrian']) ?>
            </span>

        <?php else: ?>

            <span class="text-muted">-</span>

        <?php endif; ?>
    </td>


    <!-- TANGGAL -->
    <td>
        <?= !empty($row['queue_date'])
            ? date('d-m-Y', strtotime($row['queue_date']))
            : '-' ?>
    </td>


    <!-- CUSTOMER -->
    <td>
        <strong>
            <?= esc($row['nama_customer'] ?? '-') ?>
        </strong>
    </td>


    
<!-- NAMA CETAKAN + PREVIEW -->
<td>

    <?php if (!empty($row['nama_cetakan'])): ?>

        <span class="production-print-name">

            <?= esc($row['nama_cetakan']) ?>

            <?php if (($row['status_cetakan'] ?? '') === 'urgent'): ?>

              <span  class="production-urgent-label"  style="
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-left: 6px;
        font-size: 10px;
        font-weight: 700;
        color: #dc3545;
        vertical-align: middle;
    "
>
    <span class="production-urgent-label"
        style="
            display: inline-block;
            width: 8px;
            height: 8px;
            min-width: 8px;
            background-color: #dc3545;
            border-radius: 50%;
        "
    ></span>

    <span>URGENT</span>
</span>

            <?php endif; ?>

            <?php if (!empty($row['preview_image'])): ?>

                <span class="production-preview-tooltip">

                    <img
                        src="<?= base_url(
                            'uploads/order_previews/' .
                            $row['preview_image']
                        ) ?>"
                        alt="Preview cetakan"
                    >

                </span>

            <?php endif; ?>

        </span>

    <?php else: ?>

        <span class="text-muted">-</span>

    <?php endif; ?>

</td>




    <!-- LAYOUT -->
    <td>

        <?= esc(
            $row['layout'] ?? 0
        ) ?>

        m

    </td>


    <!-- JUMLAH -->
    <td>

        <?= esc(
            $row['jumlah_cetak'] ?? 0
        ) ?>x

    </td>


    
<!-- TOTAL + PROGRESS KESELURUHAN -->
<td align="center">
    <?php
    $jumlah = (int) ($row['jumlah_cetak'] ?? 0);
    $printedCount = (int) ($row['total_printed_count'] ?? 0);
    $remainingCount = max(0, $jumlah - $printedCount);
    $percent = $jumlah > 0
        ? min(100, round(($printedCount / $jumlah) * 100, 1))
        : 0;
    ?>

    <div class="fw-semibold mb-1">
        <?= esc($jumlah) ?> x Cetak
    </div>

    <div class="production-progress" data-order-progress>
        <div class="text-center small mb-1">
            <span data-order-progress-percent>
                <?= esc(number_format($percent, 1, ',', '.')) ?>%
            </span>
        </div>

        <div class="progress" role="progressbar"
             aria-valuemin="0" aria-valuemax="100"
             aria-valuenow="<?= esc($percent) ?>"
             style="height:8px;">
            <div class="progress-bar bg-success"
                 data-order-progress-bar
                 style="width:<?= esc($percent) ?>%;">
            </div>
        </div>

        <div class="small mt-1" data-order-remaining>
            <span class="text-danger">
                Sisa:
                <strong><?= esc($remainingCount) ?>x Cetak</strong>
            </span>
        </div>

        <div class="small text-success">
    <?= esc(rtrim(rtrim(number_format((float)($row['total_printed_meter'] ?? 0), 2, ',', '.'), '0'), ',')) ?>
    m /
    <?= esc(rtrim(rtrim(number_format((float)($row['total_cetak'] ?? 0), 2, ',', '.'), '0'), ',')) ?>
    m
</div>
    </div>
</td>

    
<!-- STATUS -->
<td>
    <?php
    $statusProduksi = $row['status_produksi'] ?? '';

    $statusLabel = match ($statusProduksi) {
        'tiff_ready' => 'MENUNGGU DI-RIPPING',
        'antri'      => 'ANTRI',
        'cetak'      => 'CETAK',
        're_print'   => 'RE-PRINT',
        'selesai'    => 'SELESAI',
        default      => '-',
    };

    $statusClass = match ($statusProduksi) {
        'selesai' => 'bg-success',
        'cetak'   => 'bg-primary',
        'antri'   => 'bg-secondary',
        default   => 'bg-secondary',
    };
    ?>

    <span class="badge <?= esc($statusClass) ?>" data-production-status>
        <?= esc($statusLabel) ?>
    </span>
</td>



        
<!-- AKSI -->
<td>
    <?php if (($row['status_produksi'] ?? '') === 'tiff_ready'): ?>

        <button
            type="button"
            class="btn btn-primary btn-sm btn-production-status"
            data-detail-id="<?= esc($row['id']) ?>"
            data-next-status="ripping">
            Ripping
        </button>

    <?php elseif (($row['status_produksi'] ?? '') === 'antri'): ?>

        <button
            type="button"
            class="btn btn-success btn-sm btn-production-status"
            data-detail-id="<?= esc($row['id']) ?>"
            data-next-status="cetak">
            Cetak
        </button>

   
<?php elseif (($row['status_produksi'] ?? '') === 'cetak'): ?>

    <div class="d-flex flex-column gap-2">
        <button
            type="button"
            class="btn btn-warning btn-sm btn-production-status"
            data-detail-id="<?= esc($row['id']) ?>"
            data-next-status="progress"
            data-printed-count="<?= esc($row['printed_count'] ?? 0) ?>"
            data-target-count="<?= esc($row['target_count'] ?? 0) ?>">
            <i class="bi bi-speedometer2 me-1"></i>
            Update Progres
        </button>

        <button
            type="button"
            class="btn btn-primary btn-sm btn-production-status"
            data-detail-id="<?= esc($row['id']) ?>"
            data-next-status="selesai_sesi">
            <i class="bi bi-check-circle me-1"></i>
            Selesaikan Sesi
        </button>
    </div>


    <?php else: ?>

        <span class="text-muted">-</span>

    <?php endif; ?>
</td>


</tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>
    </div>

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const endpoint = '<?= site_url('production/status/update') ?>';

    const formatMeter = (value) => {
        return Number(value).toLocaleString('id-ID', {
            minimumFractionDigits: 0,
            maximumFractionDigits: 2
        });
    };

    
const orderProgressHtml = (printed, total, remaining, percent, printedMeter, totalMeter) => {
    const safeTotal = Math.max(0, Number(total) || 0);
    const safePrinted = Math.max(0, Number(printed) || 0);
    const safeRemaining = Math.max(0, Number(remaining) || 0);
    const safePercent = Math.min(100, Math.max(0, Number(percent) || 0));

    const formattedPercent = safePercent.toLocaleString('id-ID', {
        minimumFractionDigits: 1,
        maximumFractionDigits: 1
    });

    return `
        <div class="fw-semibold mb-1">
            ${safeTotal} x Cetak
        </div>

        <div class="production-progress" data-order-progress>
            <div class="text-center small mb-1">
                <span data-order-progress-percent>
                    ${formattedPercent}%
                </span>
            </div>

            <div class="progress"
                 role="progressbar"
                 aria-valuemin="0"
                 aria-valuemax="100"
                 aria-valuenow="${safePercent}"
                 style="height:8px;">
                <div class="progress-bar bg-success"
                     data-order-progress-bar
                     style="width:${safePercent}%;">
                </div>
            </div>

            <div class="small mt-1" data-order-remaining>
                <span class="text-danger">
                    Sisa:
                    <strong>${safeRemaining}x Cetak</strong>
                </span>
            </div>

            <div class="small text-success">
                ${formatMeter(printedMeter)} m /
                ${formatMeter(totalMeter)} m
            </div>
        </div>
    `;
};

    const updateOrderProgressCell = (row, data) => {
        const total = Number(data.total_order_count ?? 0);
        const printed = Number(data.total_printed_count ?? 0);
        const remaining = Number(data.remaining_count ?? Math.max(0, total - printed));
        const percent = Number(data.progress_percent ?? (total > 0 ? printed / total * 100 : 0));
        row.cells[6].innerHTML = orderProgressHtml(printed, total, remaining, Math.round(percent * 10) / 10,
            Number(data.total_printed_meter ?? 0), Number(data.total_order_meter ?? 0));
    };

    const progressButtonHtml = (detailId, printed, target) => `
        <button type="button" class="btn btn-warning btn-sm btn-production-status"
            data-detail-id="${detailId}" data-next-status="progress"
            data-printed-count="${printed}" data-target-count="${target}">
            <i class="bi bi-speedometer2 me-1"></i> Update Progres
        </button>`;

    document.addEventListener('click', async function (event) {
        const button = event.target.closest('.btn-production-status');

        if (!button || button.disabled) {
            return;
        }

        const detailId = button.dataset.detailId;
        const nextStatus = button.dataset.nextStatus;

        if (!detailId || !nextStatus) {
            return;
        }

        let targetCount = null;
        let printedCount = null;

        if (nextStatus === 'ripping') {
            const confirmation = await Swal.fire({
                icon: 'question',
                title: 'Ripping File?',
                text: 'File akan di-ripping lalu masuk ke antrian.',
                showCancelButton: true,
                confirmButtonText: 'Ya, Ripping',
                cancelButtonText: 'Batal'
            });

            if (!confirmation.isConfirmed) {
                return;
            }

        } else if (nextStatus === 'cetak') {
            const confirmation = await Swal.fire({
                icon: 'question', title: 'Konfirmasi Mulai Cetak',
                text: 'Masukkan target jumlah cetak untuk sesi ini.',
                input: 'number', inputLabel: 'Target cetak (kali)',
                inputPlaceholder: 'Contoh: 15',
                inputAttributes: { min: '1', step: '1' },
                showCancelButton: true, confirmButtonText: 'Mulai Cetak', cancelButtonText: 'Batal',
                inputValidator: (value) => {
                    const raw = String(value ?? '').trim();
                    if (!/^[1-9]\d*$/.test(raw)) return 'Target harus berupa bilangan bulat lebih besar dari 0.';
                    return undefined;
                }
            });
            if (!confirmation.isConfirmed) return;
            targetCount = String(confirmation.value).trim();

        } else if (nextStatus === 'progress') {
            const currentPrinted = Number(button.dataset.printedCount || 0);
            const currentTarget = Number(button.dataset.targetCount || 0);
            const confirmation = await Swal.fire({
                icon: 'question', title: 'Update Progres Cetak',
                html: `<p class="mb-2">Progres sesi: <strong>${currentPrinted} / ${currentTarget}x</strong></p>
                    <p class="text-muted small">Masukkan total jumlah yang sudah tercetak pada sesi ini, bukan jumlah tambahan.</p>`,
                input: 'number', inputLabel: 'Total aktual tercetak (kali)',
                inputValue: String(currentPrinted),
                inputAttributes: { min: String(currentPrinted), max: String(currentTarget), step: '1' },
                showCancelButton: true, confirmButtonText: 'Simpan Progres', cancelButtonText: 'Batal',
                inputValidator: (value) => {
                    const raw = String(value ?? '').trim();
                    if (!/^\d+$/.test(raw)) return 'Jumlah aktual wajib berupa bilangan bulat.';
                    const number = Number(raw);
                    if (number < currentPrinted) return 'Jumlah aktual tidak boleh kurang dari progres sebelumnya.';
                    if (number > currentTarget) return 'Jumlah aktual tidak boleh melebihi target sesi.';
                    return undefined;
                }
            });
            if (!confirmation.isConfirmed) return;
            printedCount = String(confirmation.value).trim();

        } else if (nextStatus === 'selesai_sesi') {
            const confirmation = await Swal.fire({
                icon: 'question',
                title: 'Selesaikan Sesi Cetak?',
                text: 'Pastikan jumlah aktual sudah diperbarui sebelum sesi ditutup.',
                showCancelButton: true,
                confirmButtonText: 'Ya, Selesaikan',
                cancelButtonText: 'Kembali',
                confirmButtonColor: '#198754'
            });

            if (!confirmation.isConfirmed) {
                return;
            }

        } else {
            return;
        }

        button.disabled = true;

        try {
            const formData = new FormData();

            formData.append('detail_id', detailId);
            formData.append('status_produksi', nextStatus);

            if (nextStatus === 'cetak') {
                formData.append('target_count', targetCount);
            }

            if (nextStatus === 'progress') {
                formData.append('printed_count', printedCount);
            }

            const csrfInput = document.querySelector(
                'input[name="<?= csrf_token() ?>"]'
            );

            if (csrfInput) {
                formData.append(csrfInput.name, csrfInput.value);
            }

            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            const data = await response.json();

            if (!response.ok || data.success !== true) {
                throw new Error(data.message || 'Permintaan gagal diproses.');
            }

if (data.csrfHash) {
    const csrfInput = document.querySelector(
        'input[name="<?= csrf_token() ?>"]'
    );

    if (csrfInput) {
        csrfInput.value = data.csrfHash;
    }
}

            const row = button.closest('tr');
const totalCell = row.cells[6];
const statusCell = row.cells[7];
const actionCell = row.cells[8];

// Perbarui progress keseluruhan jika respons server menyertakan data.
if (
    data.total_printed_count !== undefined && data.total_order_count !== undefined
) {
    updateOrderProgressCell(row, data);
}

if (data.status_produksi === 'antri') {
    statusCell.innerHTML =
        '<span class="badge bg-secondary" data-production-status>ANTRI</span>';

    actionCell.innerHTML = `
        <button
            type="button"
            class="btn btn-success btn-sm btn-production-status"
            data-detail-id="${detailId}"
            data-next-status="cetak">
            <i class="bi bi-printer me-1"></i>
            Cetak
        </button>
    `;

} else if (data.status_produksi === 'cetak') {
    statusCell.innerHTML =
        '<span class="badge bg-primary" data-production-status>CETAK</span>';

    const target = Number(data.target_count || 0);
    const printed = Number(data.printed_count || 0);

    actionCell.innerHTML = `
        <div class="d-flex flex-column gap-2">
            ${progressButtonHtml(detailId, printed, target)}

            <button
                type="button"
                class="btn btn-primary btn-sm btn-production-status"
                data-detail-id="${detailId}"
                data-next-status="selesai_sesi">
                <i class="bi bi-check-circle me-1"></i>
                Selesaikan Sesi
            </button>
        </div>
    `;

} else if (data.status_produksi === 'selesai') {
    statusCell.innerHTML =
        '<span class="badge bg-success" data-production-status>SELESAI</span>';

    actionCell.innerHTML =
        '<span class="text-success small">Pekerjaan selesai</span>';
}

            await Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: data.message || 'Pekerjaan berhasil diperbarui.',
                timer: 1400,
                showConfirmButton: false
            });

        } catch (error) {
            await Swal.fire({
                icon: 'error',
                title: 'Gagal',
                text: error.message ||
                    'Terjadi kesalahan saat menghubungi server.'
            });

        } finally {
            button.disabled = false;
        }
    });
});
</script>


<?= $this->endSection() ?>
