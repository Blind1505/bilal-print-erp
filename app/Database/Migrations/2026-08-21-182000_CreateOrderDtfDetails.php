<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrderDtfDetails extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],

            'order_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],

            'nama_cetakan' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],

            'layout' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0,
            ],

            'jumlah_cetak' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'default'    => 1,
            ],

            'total_cetak' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0,
            ],

            'status_cetakan' => [
                'type'       => 'ENUM',
                'constraint' => [
                    'normal',
                    'urgent',
                ],
                'default' => 'normal',
            ],

            'estimasi_selesai' => [
                'type' => 'DATETIME',
                'null' => true,
            ],

            'catatan' => [
                'type' => 'TEXT',
                'null' => true,
            ],

            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],

            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('order_id');
        $this->forge->addKey('status_cetakan');

        $this->forge->createTable('order_dtf_details');

        // Relasi ke tabel orders
        $this->db->query("
            ALTER TABLE order_dtf_details
            ADD CONSTRAINT fk_dtf_details_order
            FOREIGN KEY (order_id)
            REFERENCES orders(id)
            ON DELETE RESTRICT
            ON UPDATE CASCADE
        ");
    }

    public function down()
    {
        $this->db->query("
            ALTER TABLE order_dtf_details
            DROP FOREIGN KEY fk_dtf_details_order
        ");

        $this->forge->dropTable('order_dtf_details');
    }
}
