<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MoveDtfPreparationStatusToOrders extends Migration
{
    public function up()
    {
        // Status persiapan berada di level order, bukan pada setiap detail DTF.
        $this->forge->addColumn('orders', [
            'status_produksi' => [
                'type'       => 'ENUM',
                'constraint' => ['setting_gambar', 'layout'],
                'default'    => 'setting_gambar',
                'after'      => 'order_type',
            ],
        ]);

        // Order yang sudah memiliki detail dianggap telah menyelesaikan tahap layout.
        $this->db->query("
            UPDATE orders
            SET status_produksi = 'layout'
            WHERE id IN (
                SELECT DISTINCT order_id
                FROM order_dtf_details
            )
        ");

        // Detail yang sebelumnya masih memakai status persiapan dipindahkan
        // ke tahap awal produksi. Status persiapan kini disimpan di orders.
        $this->db->query("
            UPDATE order_dtf_details
            SET status_produksi = 'pdf_ready'
            WHERE status_produksi IN ('setting_gambar', 'layout')
        ");

        $this->forge->modifyColumn('order_dtf_details', [
            'status_produksi' => [
                'type'       => 'ENUM',
                'constraint' => [
                    'pdf_ready',
                    'tiff_ready',
                    'antri',
                    'cetak',
                    're_print',
                    'selesai',
                ],
                'default' => 'pdf_ready',
            ],
        ]);
    }

    public function down()
    {
        // Rollback mengembalikan enum lama, tetapi tidak dapat merekonstruksi
        // apakah detail pdf_ready sebelumnya berstatus setting_gambar atau layout.
        $this->forge->modifyColumn('order_dtf_details', [
            'status_produksi' => [
                'type'       => 'ENUM',
                'constraint' => [
                    'setting_gambar',
                    'layout',
                    'pdf_ready',
                    'tiff_ready',
                    'antri',
                    'cetak',
                    're_print',
                    'selesai',
                ],
                'default' => 'setting_gambar',
            ],
        ]);

        $this->forge->dropColumn('orders', 'status_produksi');
    }
}
