<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Models;

use App\Models\ERPModel;

class InventoryMaterialModel extends ERPModel
{
    protected $table = 'inventory_materials';
    protected $primaryKey = 'id';
    protected $allowedFields = ['category_id', 'nama_bahan', 'satuan','icon','stok_minimum', 'status'];
}
