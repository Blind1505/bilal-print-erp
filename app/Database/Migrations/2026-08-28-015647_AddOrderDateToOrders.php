<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddOrderDateToOrders extends Migration
{
    public function up()
    {
        // Tambahkan kolom tanggal pesanan
        $this->forge->addColumn('orders', [
            'order_date' => [
                'type'  => 'DATE',
                'null'  => true,
                'after' => 'customer_id',
            ],
        ]);

        // Tambahkan index order_date
        $this->db->query(
            'ALTER TABLE orders
             ADD INDEX idx_orders_order_date (order_date)'
        );
    }

    public function down()
    {
        // Hapus index terlebih dahulu
        $this->db->query(
            'ALTER TABLE orders
             DROP INDEX idx_orders_order_date'
        );

        // Hapus kolom order_date
        $this->forge->dropColumn('orders', 'order_date');
    }
}
