<?php

namespace App\Modules\Order\Models;

use App\Models\ERPModel;

class OrderModel extends ERPModel
{
    protected $table = 'orders';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'customer_id',
        'order_date',
        'channel',
        'external_order_id',
        'order_type',
        'status_produksi',
        'order_status',
        'payment_status',
        'handover_status',
        'catatan',
    ];

    protected $useTimestamps = true;
}