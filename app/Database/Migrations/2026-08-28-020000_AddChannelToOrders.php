<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddChannelToOrders extends Migration
{
    public function up()
    {
        // Tambahkan kolom channel dan external_order_id
        $this->forge->addColumn('orders', [
            'channel' => [
                'type'       => 'ENUM',
                'constraint' => [
                    'offline',
                    'shopee',
                ],
                'default' => 'offline',
                'after'   => 'order_type',
            ],

            'external_order_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'channel',
            ],
        ]);

        // Index channel
        $this->db->query(
            'ALTER TABLE orders
             ADD INDEX idx_orders_channel (channel)'
        );

        // Index external_order_id
        $this->db->query(
            'ALTER TABLE orders
             ADD INDEX idx_orders_external_order_id (external_order_id)'
        );
    }

    public function down()
    {
        // Hapus index terlebih dahulu
        $this->db->query(
            'ALTER TABLE orders
             DROP INDEX idx_orders_channel'
        );

        $this->db->query(
            'ALTER TABLE orders
             DROP INDEX idx_orders_external_order_id'
        );

        // Hapus kolom
        $this->forge->dropColumn(
            'orders',
            ['channel', 'external_order_id']
        );
    }
}
