<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterOrderDtfDetailsAddChecklist extends Migration
{
    public function up()
    {
        $this->forge->addColumn('order_dtf_details', [
            'setting_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'catatan',
            ],

            'layout_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'setting_at',
            ],

            'pdf_ready_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'layout_at',
            ],

            'tiff_ready_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'pdf_ready_at',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('order_dtf_details', [
            'setting_at',
            'layout_at',
            'pdf_ready_at',
            'tiff_ready_at',
        ]);
    }
}