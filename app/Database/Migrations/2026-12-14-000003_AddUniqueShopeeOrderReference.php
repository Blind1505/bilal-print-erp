<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUniqueShopeeOrderReference extends Migration
{
    private const INDEX_NAME = 'uq_orders_channel_external_order_id';

    public function up()
    {
        // Abort safely rather than deleting or changing existing order data.
        $duplicates = $this->db->query("
            SELECT channel, external_order_id, COUNT(*) AS total
            FROM orders
            WHERE external_order_id IS NOT NULL AND external_order_id <> ''
            GROUP BY channel, external_order_id
            HAVING COUNT(*) > 1
            LIMIT 5
        ")->getResultArray();

        if (!empty($duplicates)) {
            throw new \RuntimeException(
                'Migration dibatalkan: ditemukan nomor order eksternal duplikat. '
                . 'Periksa dan selesaikan duplikasi sebelum menjalankan migration ini.'
            );
        }

        $this->db->query(
            'ALTER TABLE orders ADD UNIQUE INDEX ' . self::INDEX_NAME
            . ' (channel, external_order_id)'
        );
    }

    public function down()
    {
        $this->db->query(
            'ALTER TABLE orders DROP INDEX ' . self::INDEX_NAME
        );
    }
}
