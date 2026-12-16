<?php

namespace App\Modules\Order\Models;

use App\Models\ERPModel;

class OrderDtfDetailJasaModel extends ERPModel
{
    protected $table = 'order_dtf_detail_jasa';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'order_dtf_detail_id',
        'master_jasa_id',
        'jumlah',
        'harga',
        'total',
    ];

    protected $useTimestamps = true;
}