<?php

namespace App\Modules\Order\Models;

use App\Models\ERPModel;

class MasterMesinModel extends ERPModel
{
    protected $table = 'master_mesin';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nama_mesin',
        'status',
    ];

    protected $useTimestamps = true;
}