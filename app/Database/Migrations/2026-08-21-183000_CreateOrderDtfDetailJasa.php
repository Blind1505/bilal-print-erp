<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrderDtfDetailJasa extends Migration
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

            'order_dtf_detail_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],

            'jasa_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],

            /*
             * Harga jasa saat jasa tersebut dipilih
             * pada order.
             *
             * Tidak mengambil harga master secara realtime
             * ketika order lama dibuka kembali.
             */
            'harga' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0,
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

        $this->forge->addKey('order_dtf_detail_id');
        $this->forge->addKey('jasa_id');

        $this->forge->createTable('order_dtf_detail_jasa');
    }

    public function down()
    {
        $this->forge->dropTable('order_dtf_detail_jasa');
    }
}