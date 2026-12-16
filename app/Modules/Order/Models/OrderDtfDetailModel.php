<?php

namespace App\Modules\Order\Models;

use App\Models\ERPModel;

class OrderDtfDetailModel extends ERPModel
{
    protected $table = 'order_dtf_details';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'order_id',
        'nama_cetakan',
        'layout',
        'jumlah_cetak',
        'total_cetak',
        'status_cetakan',
        'estimasi_selesai',
        'catatan',
        'preview_image',
        'mesin_id',
        'status_produksi',
        'nomor_antrian',
        'pdf_ready_at',
        'tiff_ready_at',
        'queue_date',
    ];

    protected $useTimestamps = true;
}
