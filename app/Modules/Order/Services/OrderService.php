<?php

namespace App\Modules\Order\Services;

use App\Modules\Order\Models\OrderModel;
use App\Modules\Customer\Models\CustomerModel;
use App\Modules\Order\Models\OrderDtfDetailModel;
use App\Modules\Order\Models\MasterMesinModel;

class OrderService
{
    protected OrderModel $orderModel;
    protected CustomerModel $customerModel;
    protected OrderDtfDetailModel $orderDtfDetailModel;
    protected MasterMesinModel $masterMesinModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->customerModel = new CustomerModel();
        $this->orderDtfDetailModel = new OrderDtfDetailModel();
        $this->masterMesinModel = new MasterMesinModel();
    }

    /**
     * =========================================================
     * PEKERJAAN ADMIN
     * =========================================================
     *
     * Status Setting Gambar dan Layout selalu menggunakan orders.status_produksi.
     * Setelah detail dibuat, Order keluar dari checklist persiapan dan setiap
     * detail berjalan sendiri mulai dari pdf_ready.
     */
    
public function getAdminWorkList(): array
{
    // Tahap Setting Gambar dan Layout berada di level Order.
    // Order yang sudah memiliki detail tidak lagi muncul di checklist persiapan;
    // setiap detail baru dimulai dari PDF READY.
    $orders = $this->orderModel
        ->where('order_type', 'dtf')
        ->orderBy('id', 'DESC')
        ->findAll();

    $rows = [];

    foreach ($orders as $order) {
        $status = $order['status_produksi'] ?? 'setting_gambar';

        if (!in_array($status, ['setting_gambar', 'layout'], true)) {
            continue;
        }

        // Begitu detail DTF dibuat, tahap persiapan Order dianggap selesai.
        $hasDetails = $this->orderDtfDetailModel
            ->where('order_id', $order['id'])
            ->first();

        if ($hasDetails) {
            continue;
        }

        $customer = null;
        if (!empty($order['customer_id'])) {
            $customer = $this->customerModel->find($order['customer_id']);
        }

        $rows[] = [
            'order_id' => $order['id'],
            'detail_id' => null,
            'order_date' => $order['order_date'] ?? null,
            'customer' => $customer ? $customer['nama'] : '-',
            'order_type' => $order['order_type'],
            'detail' => [
                'nama_cetakan' => null,
                'layout' => null,
                'jumlah_cetak' => null,
                'total_cetak' => null,
                'preview_image' => null,
            ],
            'production_status' => $this->formatProductionStatus($status),
            'payment_status' => $order['payment_status'] ?? null,
            'order_status' => $order['order_status'] ?? null,
            'catatan' => $order['catatan'] ?? null,
        ];
    }

    return $rows;
}


    /**
     * =========================================================
     * LIST ORDER
     * =========================================================
     *
     * Untuk order yang sudah memiliki detail DTF,
     * status produksi dibaca dari masing-masing detail.
     *
     * Satu detail = satu baris.
     */
    
public function getOrderList(): array
{
    $orders = $this->orderModel
        ->where('order_type', 'dtf')
        ->orderBy('id', 'DESC')
        ->findAll();

    $rows = [];

    foreach ($orders as $order) {
        $customer = null;

        if (!empty($order['customer_id'])) {
            $customer = $this->customerModel->find(
                $order['customer_id']
            );
        }

        $dtfDetails = $this->orderDtfDetailModel
            ->where('order_id', $order['id'])
            ->orderBy('id', 'ASC')
            ->findAll();

        // Order belum memiliki detail.
        if (empty($dtfDetails)) {
            $rows[] = [
                'order_id' => $order['id'],
                'detail_id' => null,
                'order_date' => $order['order_date'] ?? null,

                'customer' => $customer
                    ? $customer['nama']
                    : '-',

                'order_type' => $order['order_type'],

                'detail' => [
                    'nama_cetakan' => null,
                    'layout' => null,
                    'jumlah_cetak' => null,
                    'total_cetak' => null,
                    'preview_image' => null,
                    'mesin_id' => null,
                    'nama_mesin' => null,
                    'nomor_antrian' => null,
                    'queue_date' => null,
                ],

                // Status produksi hanya ada jika detail sudah dibuat.
                'production_status' => null,

                'payment_status' => $order['payment_status'] ?? null,
                'order_status' => $order['order_status'] ?? null,
                'catatan' => $order['catatan'] ?? null,
            ];

            continue;
        }

        // Setiap detail ditampilkan sebagai baris tersendiri.
        foreach ($dtfDetails as $detail) {
            $mesin = null;

            if (!empty($detail['mesin_id'])) {
                $mesin = $this->masterMesinModel->find(
                    $detail['mesin_id']
                );
            }

            $status = $detail['status_produksi'] ?? null;

            $rows[] = [
                'order_id' => $order['id'],
                'detail_id' => $detail['id'],
                'order_date' => $order['order_date'] ?? null,

                'customer' => $customer
                    ? $customer['nama']
                    : '-',

                'order_type' => $order['order_type'],

                'detail' => [
                    'nama_cetakan' => $detail['nama_cetakan'],
                    'layout' => $detail['layout'],
                    'jumlah_cetak' => $detail['jumlah_cetak'],
                    'total_cetak' => $detail['total_cetak'],
                    'preview_image' => $detail['preview_image'] ?? null,

                    'mesin_id' => $detail['mesin_id'] ?? null,
                    'nama_mesin' => $mesin['nama_mesin'] ?? null,
                    'nomor_antrian' => $detail['nomor_antrian'] ?? null,
                    'queue_date' => $detail['queue_date'] ?? null,
                ],

                // Status selalu berasal dari detail ini.
                'production_status' =>
                    $this->formatProductionStatus($status),

                'payment_status' => $order['payment_status'] ?? null,
                'order_status' => $order['order_status'] ?? null,
                'catatan' => $order['catatan'] ?? null,
            ];
        }
    }

    return $rows;
}


    /**
     * =========================================================
     * NOMOR ANTRIAN PRODUKSI DTF
     * =========================================================
     *
     * Nomor antrian dihitung berdasarkan:
     * - mesin
     * - tanggal masuk antrian
     *
     * Contoh:
     * Mesin 1 - 2026-09-10:
     * 1, 2, 3, 4, ...
     *
     * Mesin 2 - 2026-09-10:
     * 1, 2, 3, 4, ...
     *
     * Tanggal baru otomatis mulai dari 1 lagi.
     */
    public function getNextQueueNumber(
        int $machineId,
        ?string $queueDate = null
    ): int {
        if ($machineId <= 0) {
            throw new \RuntimeException(
                'Mesin produksi tidak valid.'
            );
        }

        /*
         * Kalau tanggal tidak diberikan,
         * gunakan tanggal hari ini.
         */
        $queueDate = $queueDate ?? date('Y-m-d');

        /*
         * Pastikan mesin benar-benar ada
         * dan masih aktif.
         */
        $machine = $this->masterMesinModel
            ->where('id', $machineId)
            ->where('status', 'aktif')
            ->first();

        if (!$machine) {
            throw new \RuntimeException(
                'Mesin produksi tidak ditemukan atau tidak aktif.'
            );
        }

        /*
         * Batas sementara.
         *
         * Nanti kita pindahkan ke konfigurasi.
         */
        $maxQueuePerDay = 50;

        /*
         * Cari nomor antrian terakhir
         * untuk mesin dan tanggal tersebut.
         */
        $lastQueue = $this->orderDtfDetailModel
            ->selectMax('nomor_antrian')
            ->where('mesin_id', $machineId)
            ->where('queue_date', $queueDate)
            ->first();

        $lastNumber = (int) (
            $lastQueue['nomor_antrian'] ?? 0
        );

        $nextNumber = $lastNumber + 1;

        /*
         * Jangan melebihi kapasitas mesin.
         */
        if ($nextNumber > $maxQueuePerDay) {
            throw new \RuntimeException(
                'Antrian mesin sudah mencapai batas maksimal '
                . $maxQueuePerDay
                . ' antrian untuk tanggal '
                . $queueDate
                . '.'
            );
        }

        return $nextNumber;
    }

    /**
     * =========================================================
     * ASSIGN ANTRIAN PRODUKSI DTF
     * =========================================================
     *
     * Memberikan:
     * - mesin
     * - tanggal antrian
     * - nomor antrian
     *
     * kepada satu detail DTF.
     */
    public function assignQueue(
        int $detailId,
        int $machineId,
        ?string $queueDate = null
    ): array {
        if ($detailId <= 0) {
            throw new \RuntimeException(
                'Detail DTF tidak valid.'
            );
        }

        if ($machineId <= 0) {
            throw new \RuntimeException(
                'Mesin produksi tidak valid.'
            );
        }

        $queueDate = $queueDate ?? date('Y-m-d');

        /*
         * Ambil detail DTF.
         */
        $detail = $this->orderDtfDetailModel
            ->find($detailId);

        if (!$detail) {
            throw new \RuntimeException(
                'Detail DTF tidak ditemukan.'
            );
        }

        /*
         * Jangan memberikan nomor antrian
         * dua kali pada detail yang sama.
         */
        if (
            !empty($detail['mesin_id']) ||
            !empty($detail['nomor_antrian']) ||
            !empty($detail['queue_date'])
        ) {
            throw new \RuntimeException(
                'Detail DTF ini sudah memiliki antrian produksi.'
            );
        }

        /*
         * Ambil nomor berikutnya.
         */
        $nomorAntrian = $this->getNextQueueNumber(
            $machineId,
            $queueDate
        );

        /*
         * Simpan informasi antrian.
         */
        $updated = $this->orderDtfDetailModel->update(
            $detailId,
            [
                'mesin_id'      => $machineId,
                'queue_date'    => $queueDate,
                'nomor_antrian' => $nomorAntrian,
            ]
        );

        if (!$updated) {
            throw new \RuntimeException(
                'Gagal menyimpan nomor antrian.'
            );
        }

        return [
            'detail_id'     => $detailId,
            'mesin_id'      => $machineId,
            'queue_date'    => $queueDate,
            'nomor_antrian' => $nomorAntrian,
        ];
    }

    /**
     * =========================================================
     * FORMAT STATUS PRODUKSI
     * =========================================================
     */
    protected function formatProductionStatus(
        ?string $status
    ): string {
        return match ($status) {

            'setting_gambar' =>
                'Setting Gambar',

            'layout' =>
                'Layout',

            'pdf_ready' =>
                'PDF READY',

            'tiff_ready' =>
                'TIFF READY',

            'prn' =>
                'PRN',

            'antri' =>
                'ANTRI',

            'cetak' =>
                'CETAK',

            're_print' =>
                'RE-PRINT',

            'selesai' =>
                'SELESAI',

            default =>
                '-',
        };
    }
}