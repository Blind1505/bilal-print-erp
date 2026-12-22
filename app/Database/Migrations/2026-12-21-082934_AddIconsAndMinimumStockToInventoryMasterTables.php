<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIconsAndMinimumStockToInventoryMasterTables extends Migration
{
    public function up()
    {
        $this->forge->addColumn('inventory_categories', [
            'icon' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'package',
                'after'      => 'nama_kategori',
            ],
        ]);

        $this->forge->addColumn('inventory_materials', [
            'icon' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'box',
                'after'      => 'nama_bahan',
            ],
            'stok_minimum' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'default'    => 0,
                'after'      => 'satuan',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('inventory_materials', [
            'icon',
            'stok_minimum',
        ]);

        $this->forge->dropColumn('inventory_categories', 'icon');
    }
}