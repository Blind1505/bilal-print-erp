<?php

namespace App\Modules\MasterJasa\Models;

use App\Models\ERPModel;

class MasterJasaModel extends ERPModel
{
    protected $table = 'master_jasa';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nama_jasa',
        'harga',
        'status',
    ];
}