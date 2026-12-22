<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInventoryMasterTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_kategori' => ['type' => 'VARCHAR', 'constraint' => 100],
            'status' => ['type' => 'ENUM', 'constraint' => ['aktif', 'nonaktif'], 'default' => 'aktif'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['nama_kategori', 'status']);
        $this->forge->createTable('inventory_categories');

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'category_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nama_bahan' => ['type' => 'VARCHAR', 'constraint' => 100],
            'satuan' => ['type' => 'VARCHAR', 'constraint' => 30],
            'status' => ['type' => 'ENUM', 'constraint' => ['aktif', 'nonaktif'], 'default' => 'aktif'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['category_id', 'nama_bahan', 'status']);
        $this->forge->addForeignKey('category_id', 'inventory_categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('inventory_materials');
    }

    public function down()
    {
        $this->forge->dropTable('inventory_materials', true);
        $this->forge->dropTable('inventory_categories', true);
    }
}
