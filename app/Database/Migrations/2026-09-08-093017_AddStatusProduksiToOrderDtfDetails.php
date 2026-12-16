<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusProduksiToOrderDtfDetails extends Migration
{
    public function up()
    {
        $this->forge->addColumn('order_dtf_details', [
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
                'after'   => 'tiff_ready_at',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn(
            'order_dtf_details',
            'status_produksi'
        );
    }
}