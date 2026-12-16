<?php

namespace App\Modules\Production\Models;

use CodeIgniter\Model;

class ProductionPrintRunModel extends Model
{
    protected $table            = 'production_print_runs';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'order_dtf_detail_id',
        'target_meter',
        'target_count',
        'printed_count',
        'printed_meter',
        'status',
        'started_by',
        'started_at',
        'finished_at',
    ];

    protected $useTimestamps = false;
}
