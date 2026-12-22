<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Models;

use App\Models\ERPModel;

class InventoryCategoryModel extends ERPModel
{
    protected $table = 'inventory_categories';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_kategori','icon', 'status'];
}
