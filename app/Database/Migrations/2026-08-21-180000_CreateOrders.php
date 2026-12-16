<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOrders extends Migration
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

            'customer_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],

            'order_type' => [
                'type'       => 'ENUM',
                'constraint' => [
                    'dtf',
                    'kaos_polos',
                    'full_order',
                    'kaos_anak',
                    'jogger',
                ],
            ],

            'order_status' => [
                'type'       => 'ENUM',
                'constraint' => [
                    'active',
                    'closed',
                    'cancelled',
                ],
                'default' => 'active',
            ],

            'payment_status' => [
                'type'       => 'ENUM',
                'constraint' => [
                    'belum_bayar',
                    'dp',
                    'lunas',
                ],
                'default' => 'belum_bayar',
            ],

            'handover_status' => [
                'type'       => 'ENUM',
                'constraint' => [
                    'belum_diserahkan',
                    'siap_diambil',
                    'diserahkan',
                ],
                'default' => 'belum_diserahkan',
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
        $this->forge->addKey('customer_id');
        $this->forge->addKey('order_type');
        $this->forge->addKey('order_status');
        $this->forge->addKey('payment_status');
        $this->forge->addKey('handover_status');

        $this->forge->createTable('orders');

        // Relasi ke tabel customers
        $this->db->query("
            ALTER TABLE orders
            ADD CONSTRAINT fk_orders_customer
            FOREIGN KEY (customer_id)
            REFERENCES customers(id)
            ON DELETE RESTRICT
            ON UPDATE CASCADE
        ");
    }

    public function down()
    {
        $this->db->query("
            ALTER TABLE orders
            DROP FOREIGN KEY fk_orders_customer
        ");

        $this->forge->dropTable('orders');
    }
}
