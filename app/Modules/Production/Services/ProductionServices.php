<?php

namespace App\Modules\Production\Services;

use App\Modules\Auth\Models\UserModel;
use App\Modules\Order\Models\OrderDtfDetailModel;
use App\Modules\Production\Models\ProductionPrintRunModel;

class ProductionServices
{
    protected OrderDtfDetailModel $dtfDetailModel;
    protected UserModel $userModel;
    protected ProductionPrintRunModel $printRunModel;

    public function __construct()
    {
        $this->dtfDetailModel = new OrderDtfDetailModel();
        $this->userModel = new UserModel();
        $this->printRunModel = new ProductionPrintRunModel();
    }

    /**
     * Mengambil pekerjaan Operator sesuai mesin yang ditugaskan.
     *
     * Progress keseluruhan dihitung dari akumulasi printed_meter
     * sesi selesai dan sesi yang masih berjalan.
     */
    public function getOperatorWorkList(): array
    {
        $userId = (int) session()->get('user_id');
        $user = $this->userModel->find($userId);

        if (!$user || empty($user['mesin_id'])) {
            return [];
        }

        $mesinId = (int) $user['mesin_id'];

        $totalPrintedSql = "
            SELECT COALESCE(SUM(pr.printed_meter), 0)
            FROM production_print_runs pr
            WHERE pr.order_dtf_detail_id = order_dtf_details.id
              AND pr.status IN ('selesai', 'berjalan')
        ";

        return $this->dtfDetailModel
            ->select([
                'order_dtf_details.*',
                'customers.nama AS nama_customer',
                'master_mesin.nama_mesin',
            ])

            // ID sesi cetak yang sedang berjalan.
            ->select(
                "(SELECT pr.id
                  FROM production_print_runs pr
                  WHERE pr.order_dtf_detail_id = order_dtf_details.id
                    AND pr.status = 'berjalan'
                  ORDER BY pr.id DESC
                  LIMIT 1) AS print_run_id",
                false
            )

            // Target sesi yang sedang berjalan.
            ->select(
                "(SELECT pr.target_meter
                  FROM production_print_runs pr
                  WHERE pr.order_dtf_detail_id = order_dtf_details.id
                    AND pr.status = 'berjalan'
                  ORDER BY pr.id DESC
                  LIMIT 1) AS target_meter",
                false
            )

            // Aktual sesi yang sedang berjalan.
            ->select(
                "(SELECT pr.printed_meter
                  FROM production_print_runs pr
                  WHERE pr.order_dtf_detail_id = order_dtf_details.id
                    AND pr.status = 'berjalan'
                  ORDER BY pr.id DESC
                  LIMIT 1) AS printed_meter",
                false
            )

            ->select(
                "(SELECT pr.target_count
                  FROM production_print_runs pr
                  WHERE pr.order_dtf_detail_id = order_dtf_details.id
                    AND pr.status = 'berjalan'
                  ORDER BY pr.id DESC
                  LIMIT 1) AS target_count",
                false
            )
            ->select(
                "(SELECT pr.printed_count
                  FROM production_print_runs pr
                  WHERE pr.order_dtf_detail_id = order_dtf_details.id
                    AND pr.status = 'berjalan'
                  ORDER BY pr.id DESC
                  LIMIT 1) AS printed_count",
                false
            )

            // Akumulasi aktual semua sesi selesai dan berjalan.
            ->select(
                "({$totalPrintedSql}) AS total_printed_meter",
                false
            )

            ->select(
                "(SELECT COALESCE(SUM(pr.printed_count), 0)
                  FROM production_print_runs pr
                  WHERE pr.order_dtf_detail_id = order_dtf_details.id
                    AND pr.status IN ('selesai', 'berjalan')
                    AND pr.printed_count IS NOT NULL) AS total_printed_count",
                false
            )
            ->select(
                "GREATEST(
                    COALESCE(order_dtf_details.jumlah_cetak, 0)
                    - (SELECT COALESCE(SUM(pr.printed_count), 0)
                       FROM production_print_runs pr
                       WHERE pr.order_dtf_detail_id = order_dtf_details.id
                         AND pr.status IN ('selesai', 'berjalan')
                         AND pr.printed_count IS NOT NULL),
                    0
                ) AS remaining_count",
                false
            )

            // Sisa pesanan berdasarkan total_cetak.
            ->select(
                "GREATEST(
                    COALESCE(order_dtf_details.total_cetak, 0)
                    - COALESCE(({$totalPrintedSql}), 0),
                    0
                ) AS remaining_meter",
                false
            )

            // Persentase progress keseluruhan.
            ->select(
                "CASE
                    WHEN COALESCE(order_dtf_details.total_cetak, 0) > 0
                    THEN ROUND(
                        COALESCE(({$totalPrintedSql}), 0)
                        / order_dtf_details.total_cetak * 100,
                        1
                    )
                    ELSE 0
                END AS progress_percent",
                false
            )

            ->join(
                'orders',
                'orders.id = order_dtf_details.order_id',
                'inner'
            )
            ->join(
                'customers',
                'customers.id = orders.customer_id',
                'inner'
            )
            ->join(
                'master_mesin',
                'master_mesin.id = order_dtf_details.mesin_id',
                'left'
            )

            ->where('order_dtf_details.mesin_id', $mesinId)

            ->whereIn('order_dtf_details.status_produksi', [
                'tiff_ready',
                'antri',
                'cetak',
                're_print',
                'selesai',
            ])

            ->where(
                'order_dtf_details.nomor_antrian IS NOT NULL',
                null,
                false
            )

            // URGENT tampil lebih dahulu.
            ->orderBy(
                "CASE
                    WHEN order_dtf_details.status_cetakan = 'urgent'
                    THEN 0
                    ELSE 1
                END",
                'ASC',
                false
            )

            ->orderBy('order_dtf_details.queue_date', 'ASC')
            ->orderBy('order_dtf_details.nomor_antrian', 'ASC')
            ->findAll();
    }


/**
 * Rekap mingguan Operator berdasarkan mesin yang ditugaskan.
 *
 * Total pesanan menggunakan tanggal orders.created_at.
 * Meter selesai menggunakan production_print_runs.finished_at.
 */
public function getOperatorWeeklySummary(): array
{
    $userId = (int) session()->get('user_id');
    $user = $this->userModel->find($userId);

    $emptySummary = [
        'start_date' => date('Y-m-d'),
        'end_date' => date('Y-m-d'),
        'total_order_meter' => 0.0,
        'total_printed_meter' => 0.0,
        'remaining_meter' => 0.0,
        'progress_percent' => 0.0,
        'machine_name' => '-',
    ];

    if (!$user || empty($user['mesin_id'])) {
        return $emptySummary;
    }

    $db = \Config\Database::connect();
    $mesinId = (int) $user['mesin_id'];

    // Periode Senin sampai hari ini, maksimal Sabtu.
    $today = new \DateTimeImmutable('today');
    $dayOfWeek = (int) $today->format('N');

    if ($dayOfWeek === 7) {
        // Jika hari Minggu, tampilkan rekap Senin-Sabtu sebelumnya.
        $weekStart = $today->modify('monday this week');
        $weekEnd = $today->modify('last saturday');
    } else {
        $weekStart = $today->modify('monday this week');
        $weekEnd = $dayOfWeek === 6
            ? $today
            : $today;
    }

    $startDate = $weekStart->format('Y-m-d');
    $endDate = $weekEnd->format('Y-m-d');

    $startDateTime = $startDate . ' 00:00:00';
    $endDateTime = $endDate . ' 23:59:59';

    // Total meter detail pesanan yang dibuat dalam periode.
    $orderRow = $db->table('order_dtf_details d')
        ->select('COALESCE(SUM(d.total_cetak), 0) AS total_meter', false)
        ->join('orders o', 'o.id = d.order_id', 'inner')
        ->where('d.mesin_id', $mesinId)
        ->where('o.created_at >=', $startDateTime)
        ->where('o.created_at <=', $endDateTime)
        ->get()
        ->getRowArray();

    $totalOrderMeter = (float) ($orderRow['total_meter'] ?? 0);

    // Meter sesi cetak yang diselesaikan dalam periode,
    // khusus detail pesanan yang masuk pada periode yang sama.
    $printedRow = $db->table('production_print_runs pr')
        ->select('COALESCE(SUM(pr.printed_meter), 0) AS printed_meter', false)
        ->join(
            'order_dtf_details d',
            'd.id = pr.order_dtf_detail_id',
            'inner'
        )
        ->join('orders o', 'o.id = d.order_id', 'inner')
        ->where('d.mesin_id', $mesinId)
        ->where('pr.status', 'selesai')
        ->where('pr.finished_at >=', $startDateTime)
        ->where('pr.finished_at <=', $endDateTime)
        ->where('o.created_at >=', $startDateTime)
        ->where('o.created_at <=', $endDateTime)
        ->get()
        ->getRowArray();

    $totalPrintedMeter = (float) ($printedRow['printed_meter'] ?? 0);
    $remainingMeter = max(0, $totalOrderMeter - $totalPrintedMeter);

    $machine = $db->table('master_mesin')
        ->select('nama_mesin')
        ->where('id', $mesinId)
        ->get()
        ->getRowArray();

    return [
        'start_date' => $startDate,
        'end_date' => $endDate,
        'total_order_meter' => $totalOrderMeter,
        'total_printed_meter' => $totalPrintedMeter,
        'remaining_meter' => $remainingMeter,
        'progress_percent' => $totalOrderMeter > 0
            ? round(
                min(100, ($totalPrintedMeter / $totalOrderMeter) * 100),
                1
            )
            : 0.0,
        'machine_name' => $machine['nama_mesin'] ?? '-',
    ];
}


    /**
     * Memindahkan TIFF READY menjadi ANTRI setelah proses ripping.
     */
    public function moveTiffReadyToAntri(int $detailId): array
    {
        $userId = (int) session()->get('user_id');
        $user = $this->userModel->find($userId);

        if (!$user || empty($user['mesin_id'])) {
            return [
                'success' => false,
                'message' => 'Mesin Operator belum ditentukan.',
            ];
        }

        $detail = $this->dtfDetailModel->find($detailId);

        if (!$detail) {
            return [
                'success' => false,
                'message' => 'Detail pekerjaan tidak ditemukan.',
            ];
        }

        if ((int) $detail['mesin_id'] !== (int) $user['mesin_id']) {
            return [
                'success' => false,
                'message' => 'Pekerjaan ini bukan untuk mesin kamu.',
            ];
        }

        if (($detail['status_produksi'] ?? '') !== 'tiff_ready') {
            return [
                'success' => false,
                'message' => 'Pekerjaan tidak dalam status TIFF READY.',
            ];
        }

        $updated = $this->dtfDetailModel
            ->where('id', $detailId)
            ->where('mesin_id', (int) $user['mesin_id'])
            ->where('status_produksi', 'tiff_ready')
            ->set(['status_produksi' => 'antri'])
            ->update();

        if (!$updated) {
            return [
                'success' => false,
                'message' => 'Gagal memasukkan pekerjaan ke antrian.',
            ];
        }

        return [
            'success' => true,
            'status_produksi' => 'antri',
            'message' => 'File berhasil di-ripping dan masuk ke antrian.',
        ];
    }

    /**
     * Memulai sesi cetak dengan target meter yang diinput Operator.
     * Target sesi tidak mengubah total pesanan.
     */
    

public function moveAntriToCetak(int $detailId, int $targetCount): array
{
    $userId = (int) session()->get('user_id');
    $user = $this->userModel->find($userId);

    if (!$user || empty($user['mesin_id'])) {
        return [
            'success' => false,
            'message' => 'Mesin Operator belum ditentukan.'
        ];
    }

    if ($targetCount <= 0) {
        return [
            'success' => false,
            'message' => 'Target jumlah cetak harus lebih besar dari 0.'
        ];
    }

    $db = \Config\Database::connect();
    $machineId = (int) $user['mesin_id'];

    if (!$db->transBegin()) {
        return [
            'success' => false,
            'message' => 'Gagal memulai transaksi database.'
        ];
    }

    try {
        /*
         * LOCK MESIN
         * Menjamin hanya satu request pada mesin yang sama
         * yang dapat memulai sesi cetak dalam satu waktu.
         */
        $machineLock = $db->query(
            'SELECT id FROM master_mesin WHERE id = ? FOR UPDATE',
            [$machineId]
        );

        if ($machineLock === false || !$machineLock->getRowArray()) {
            $db->transRollback();

            return [
                'success' => false,
                'message' => 'Mesin tidak ditemukan.'
            ];
        }

        /*
         * LOCK DETAIL PEKERJAAN
         */
        $detailLock = $db->query(
            'SELECT id FROM order_dtf_details WHERE id = ? FOR UPDATE',
            [$detailId]
        );

        if ($detailLock === false || !$detailLock->getRowArray()) {
            $db->transRollback();

            return [
                'success' => false,
                'message' => 'Pekerjaan tidak ditemukan.'
            ];
        }

        $detail = $this->dtfDetailModel->find($detailId);

        if (!$detail || (int) $detail['mesin_id'] !== $machineId) {
            $db->transRollback();

            return [
                'success' => false,
                'message' => 'Pekerjaan tidak ditemukan atau bukan untuk mesin kamu.'
            ];
        }

        if (($detail['status_produksi'] ?? '') !== 'antri') {
            $db->transRollback();

            return [
                'success' => false,
                'message' => 'Pekerjaan tidak dalam status ANTRI.'
            ];
        }

        /*
         * CEK HISTORI METER LAMA
         */
        $legacy = $db->table('production_print_runs')
            ->where('order_dtf_detail_id', $detailId)
            ->where('target_count IS NULL', null, false)
            ->where('printed_meter >', 0)
            ->countAllResults();

        if ($legacy > 0) {
            $db->transRollback();

            return [
                'success' => false,
                'message' => 'Detail ini memiliki histori sesi format meter lama. Histori perlu direkonsiliasi sebelum memakai sesi jumlah cetak.'
            ];
        }

        /*
         * HITUNG TOTAL CETAK
         */
        $aggregate = $db->table('production_print_runs')
            ->select('COALESCE(SUM(printed_count), 0) AS total_count', false)
            ->where('order_dtf_detail_id', $detailId)
            ->whereIn('status', ['selesai', 'berjalan'])
            ->get()
            ->getRowArray();

        $totalPrintedCount = (int) ($aggregate['total_count'] ?? 0);
        $totalOrderCount = (int) ($detail['jumlah_cetak'] ?? 0);
        $remainingCount = max(0, $totalOrderCount - $totalPrintedCount);

        if ($remainingCount <= 0 || $targetCount > $remainingCount) {
            $db->transRollback();

            return [
                'success' => false,
                'message' => 'Target sesi melebihi sisa pesanan ' . $remainingCount . 'x.'
            ];
        }

        /*
         * CEK SESI AKTIF SATU MESIN
         *
         * Bukan lagi berdasarkan detail pekerjaan.
         * Semua pekerjaan pada mesin yang sama diperiksa.
         */
        $active = $db->table('production_print_runs pr')
            ->join(
                'order_dtf_details d',
                'd.id = pr.order_dtf_detail_id',
                'inner'
            )
            ->where('d.mesin_id', $machineId)
            ->where('pr.status', 'berjalan')
            ->countAllResults();

        if ($active > 0) {
            $db->transRollback();

            return [
                'success' => false,
                'message' => 'Masih ada sesi cetak yang berjalan pada mesin kamu. Selesaikan sesi tersebut sebelum memulai pekerjaan lain.'
            ];
        }

        /*
         * HITUNG TARGET METER
         */
        $layout = (float) ($detail['layout'] ?? 0);
        $targetMeter = round($layout * $targetCount, 2);

        /*
         * BUAT PRINT RUN
         */
        $runId = $this->printRunModel->insert([
            'order_dtf_detail_id' => $detailId,
            'target_count' => $targetCount,
            'printed_count' => 0,
            'target_meter' => number_format($targetMeter, 2, '.', ''),
            'printed_meter' => '0.00',
            'status' => 'berjalan',
            'started_by' => $userId,
            'started_at' => date('Y-m-d H:i:s'),
        ], true);

        if (!$runId) {
            $db->transRollback();

            return [
                'success' => false,
                'message' => 'Gagal membuat sesi cetak.'
            ];
        }

        /*
         * UPDATE STATUS DETAIL
         */
        $updated = $this->dtfDetailModel->update(
            $detailId,
            ['status_produksi' => 'cetak']
        );

        if (!$updated) {
            $db->transRollback();

            return [
                'success' => false,
                'message' => 'Gagal mengubah status pekerjaan.'
            ];
        }

        /*
         * VERIFIKASI TRANSAKSI
         */
        if (!$db->transStatus()) {
            $db->transRollback();

            return [
                'success' => false,
                'message' => 'Transaksi gagal. Semua perubahan dibatalkan.'
            ];
        }

        /*
         * COMMIT
         */
        if (!$db->transCommit()) {
            $db->transRollback();

            return [
                'success' => false,
                'message' => 'Gagal menyimpan transaksi cetak.'
            ];
        }

        return [
            'success' => true,
            'status_produksi' => 'cetak',
            'print_run_id' => (int) $runId,
            'target_count' => $targetCount,
            'printed_count' => 0,
            'total_printed_count' => $totalPrintedCount,
            'total_order_count' => $totalOrderCount,
            'remaining_count' => $remainingCount,
            'total_printed_meter' => round($totalPrintedCount * $layout, 2),
            'total_order_meter' => (float) ($detail['total_cetak'] ?? 0),
            'remaining_meter' => round($remainingCount * $layout, 2),
            'progress_percent' => $this->calculatePercent(
                $totalPrintedCount,
                $totalOrderCount
            ),
            'message' => 'Sesi cetak berhasil dimulai.',
        ];

    } catch (\Throwable $e) {

        try {
            $db->transRollback();
        } catch (\Throwable $rollbackError) {
            log_message(
                'error',
                'Rollback gagal: ' . $rollbackError->getMessage()
            );
        }

        log_message(
            'error',
            'moveAntriToCetak gagal: ' . $e->getMessage()
        );

        return [
            'success' => false,
            'message' => 'Terjadi kesalahan saat memulai sesi cetak.'
        ];
    }
}



    
/** Simpan total aktual jumlah cetak pada sesi aktif, bukan tambahan. */
public function updatePrintProgress(int $detailId, int $printedCount): array
{
    $userId = (int) session()->get('user_id');
    $user = $this->userModel->find($userId);

    if (!$user || empty($user['mesin_id'])) {
        return [
            'success' => false,
            'message' => 'Mesin Operator belum ditentukan.',
        ];
    }

    $machineId = (int) $user['mesin_id'];
    $db = \Config\Database::connect();

    if (!$db->transBegin()) {
        return [
            'success' => false,
            'message' => 'Gagal memulai transaksi database.',
        ];
    }

    try {
        // 1. Kunci mesin terlebih dahulu.
        $machine = $db->query(
            'SELECT id FROM master_mesin WHERE id = ? FOR UPDATE',
            [$machineId]
        )->getRowArray();

        if (!$machine) {
            throw new \RuntimeException('Mesin tidak ditemukan.');
        }

        // 2. Kunci detail pekerjaan.
        $detail = $db->query(
            'SELECT * FROM order_dtf_details WHERE id = ? FOR UPDATE',
            [$detailId]
        )->getRowArray();

        if (!$detail || (int) $detail['mesin_id'] !== $machineId) {
            throw new \RuntimeException(
                'Pekerjaan tidak ditemukan atau bukan untuk mesin kamu.'
            );
        }

        if (($detail['status_produksi'] ?? '') !== 'cetak') {
            throw new \RuntimeException(
                'Pekerjaan tidak sedang dalam proses cetak.'
            );
        }

        // 3. Kunci sesi cetak aktif.
        $run = $db->query(
            "SELECT *
             FROM production_print_runs
             WHERE order_dtf_detail_id = ?
               AND status = 'berjalan'
             ORDER BY id DESC
             LIMIT 1
             FOR UPDATE",
            [$detailId]
        )->getRowArray();

        if (!$run || $run['target_count'] === null) {
            throw new \RuntimeException(
                'Sesi cetak jumlah tidak ditemukan.'
            );
        }

        $current = (int) ($run['printed_count'] ?? 0);
        $target = (int) $run['target_count'];

        if (
            $printedCount < $current ||
            $printedCount < 0 ||
            $printedCount > $target
        ) {
            throw new \RuntimeException(
                'Jumlah aktual harus di antara progres sebelumnya dan target sesi.'
            );
        }

        // Perhitungan meter tetap menggunakan rumus sebelumnya.
        $layout = (float) ($detail['layout'] ?? 0);
        $printedMeter = round($printedCount * $layout, 2);

        $updated = $db->table('production_print_runs')
            ->where('id', $run['id'])
            ->where('status', 'berjalan')
            ->update([
                'printed_count' => $printedCount,
                'printed_meter' => number_format(
                    $printedMeter,
                    2,
                    '.',
                    ''
                ),
            ]);

        if (!$updated ) {
            throw new \RuntimeException(
                'Gagal memperbarui progres cetak.'
            );
        }

        // Akumulasi sesi selesai dan sesi aktif.
        $aggregate = $db->table('production_print_runs')
            ->select(
                'COALESCE(SUM(printed_count), 0) AS total_count',
                false
            )
            ->where('order_dtf_detail_id', $detailId)
            ->whereIn('status', ['selesai', 'berjalan'])
            ->get()
            ->getRowArray();

        $totalPrintedCount = (int) ($aggregate['total_count'] ?? 0);
        $totalOrderCount = (int) ($detail['jumlah_cetak'] ?? 0);
        $remainingCount = max(
            0,
            $totalOrderCount - $totalPrintedCount
        );

        if (!$db->transStatus()) {
            throw new \RuntimeException(
                'Transaksi gagal. Perubahan progres dibatalkan.'
            );
        }

        if (!$db->transCommit()) {
            throw new \RuntimeException(
                'Gagal menyimpan transaksi progres cetak.'
            );
        }

        $totalMeter = (float) ($detail['total_cetak'] ?? 0);

        return [
            'success' => true,
            'status_produksi' => 'cetak',
            'print_run_id' => (int) $run['id'],
            'target_count' => $target,
            'printed_count' => $printedCount,
            'total_printed_count' => $totalPrintedCount,
            'total_order_count' => $totalOrderCount,
            'remaining_count' => $remainingCount,
            'total_printed_meter' => round(
                $totalPrintedCount * $layout,
                2
            ),
            'total_order_meter' => $totalMeter,
            'remaining_meter' => round(
                $remainingCount * $layout,
                2
            ),
            'progress_percent' => $this->calculatePercent(
                $totalPrintedCount,
                $totalOrderCount
            ),
            'session_progress_percent' => $this->calculatePercent(
                $printedCount,
                $target
            ),
            'message' => 'Progres cetak berhasil diperbarui.',
        ];

    } catch (\Throwable $e) {
        $db->transRollback();

        log_message(
            'error',
            'updatePrintProgress gagal: ' . $e->getMessage()
        );

        return [
            'success' => false,
            'message' => $e instanceof \RuntimeException
                ? $e->getMessage()
                : 'Terjadi kesalahan saat memperbarui progres cetak.',
        ];
    }
}

    
/** Menyelesaikan sesi cetak aktif dan memperbarui status detail secara atomik. */
public function finishPrintRun(int $detailId): array
{
    $userId = (int) session()->get('user_id');
    $user = $this->userModel->find($userId);

    if (!$user || empty($user['mesin_id'])) {
        return [
            'success' => false,
            'message' => 'Mesin Operator belum ditentukan.',
        ];
    }

    $machineId = (int) $user['mesin_id'];
    $db = \Config\Database::connect();

    if (!$db->transBegin()) {
        return [
            'success' => false,
            'message' => 'Gagal memulai transaksi database.',
        ];
    }

    try {
        // 1. Kunci mesin. Urutannya harus sama dengan updatePrintProgress().
        $machine = $db->query(
            'SELECT id FROM master_mesin WHERE id = ? FOR UPDATE',
            [$machineId]
        )->getRowArray();

        if (!$machine) {
            throw new \RuntimeException('Mesin tidak ditemukan.');
        }

        // 2. Kunci detail pekerjaan.
        $detail = $db->query(
            'SELECT * FROM order_dtf_details WHERE id = ? FOR UPDATE',
            [$detailId]
        )->getRowArray();

        if (!$detail || (int) $detail['mesin_id'] !== $machineId) {
            throw new \RuntimeException(
                'Pekerjaan tidak ditemukan atau bukan untuk mesin kamu.'
            );
        }

        if (($detail['status_produksi'] ?? '') !== 'cetak') {
            throw new \RuntimeException(
                'Pekerjaan tidak sedang dalam proses cetak.'
            );
        }

        // 3. Kunci sesi yang masih berjalan.
        $run = $db->query(
            "SELECT *
             FROM production_print_runs
             WHERE order_dtf_detail_id = ?
               AND status = 'berjalan'
             ORDER BY id DESC
             LIMIT 1
             FOR UPDATE",
            [$detailId]
        )->getRowArray();

        if (!$run || $run['target_count'] === null) {
            throw new \RuntimeException(
                'Sesi cetak aktif tidak ditemukan atau sudah diselesaikan.'
            );
        }

        // Selesaikan sesi hanya jika masih berstatus berjalan.
        $updatedRun = $db->table('production_print_runs')
            ->where('id', $run['id'])
            ->where('status', 'berjalan')
            ->update([
                'status' => 'selesai',
                'finished_at' => date('Y-m-d H:i:s'),
            ]);

        if (!$updatedRun || $db->affectedRows() < 1) {
            throw new \RuntimeException(
                'Sesi cetak gagal diselesaikan atau sudah berubah.'
            );
        }

        // Hitung seluruh jumlah cetak dari sesi yang sudah selesai.
        $aggregate = $db->table('production_print_runs')
            ->select(
                'COALESCE(SUM(printed_count), 0) AS total_count',
                false
            )
            ->where('order_dtf_detail_id', $detailId)
            ->where('status', 'selesai')
            ->get()
            ->getRowArray();

        $printedCount = (int) ($aggregate['total_count'] ?? 0);
        $totalCount = (int) ($detail['jumlah_cetak'] ?? 0);

        $remainingCount = max(
            0,
            $totalCount - $printedCount
        );

        $newStatus = $remainingCount > 0
            ? 'antri'
            : 'selesai';

        // Perubahan status detail berada dalam transaksi yang sama.
        $updatedDetail = $db->table('order_dtf_details')
            ->where('id', $detailId)
            ->where('status_produksi', 'cetak')
            ->update([
                'status_produksi' => $newStatus,
            ]);

        if (!$updatedDetail || $db->affectedRows() < 1) {
            throw new \RuntimeException(
                'Gagal memperbarui status detail pekerjaan.'
            );
        }

        if (!$db->transStatus()) {
            throw new \RuntimeException(
                'Transaksi gagal. Penyelesaian sesi dibatalkan.'
            );
        }

        if (!$db->transCommit()) {
            throw new \RuntimeException(
                'Gagal menyimpan transaksi penyelesaian sesi.'
            );
        }

        // Rumus meter tetap sama seperti sebelumnya.
        $layout = (float) ($detail['layout'] ?? 0);
        $totalMeter = (float) ($detail['total_cetak'] ?? 0);
        $printedMeter = round($printedCount * $layout, 2);

        return [
            'success' => true,
            'status_produksi' => $newStatus,
            'total_printed_count' => $printedCount,
            'total_order_count' => $totalCount,
            'remaining_count' => $remainingCount,
            'total_printed_meter' => $printedMeter,
            'total_order_meter' => $totalMeter,
            'remaining_meter' => round(
                $remainingCount * $layout,
                2
            ),
            'progress_percent' => $this->calculatePercent(
                $printedCount,
                $totalCount
            ),
            'message' => $newStatus === 'selesai'
                ? 'Sesi selesai dan seluruh jumlah cetak pesanan sudah tercapai.'
                : 'Sesi selesai. Sisa ' . $remainingCount . 'x kembali ke antrian.',
        ];

    } catch (\Throwable $e) {
        $db->transRollback();

        log_message(
            'error',
            'finishPrintRun gagal: ' . $e->getMessage()
        );

        return [
            'success' => false,
            'message' => $e instanceof \RuntimeException
                ? $e->getMessage()
                : 'Terjadi kesalahan saat menyelesaikan sesi cetak.',
        ];
    }
}

    /**
     * Menghitung persentase dengan batas 0-100.
     */
    protected function calculatePercent(
        float $printed,
        float $total
    ): float {
        if ($total <= 0) {
            return 0;
        }

        return round(min(100, max(0, ($printed / $total) * 100)), 1);
    }

    /**
     * Format angka meter untuk pesan validasi.
     */
    protected function formatMeter(float $meter): string
    {
        return rtrim(
            rtrim(number_format($meter, 2, '.', ''), '0'),
            '.'
        );
    }
}