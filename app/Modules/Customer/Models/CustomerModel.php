<?php

namespace App\Modules\Customer\Models;

use App\Models\ERPModel;

class CustomerModel extends ERPModel
{
    protected $table = 'customers';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nama',
        'no_hp',
        'alamat',
        'catatan',
    ];

    protected $useTimestamps = true;
}