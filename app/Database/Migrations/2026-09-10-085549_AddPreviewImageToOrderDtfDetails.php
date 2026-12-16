<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPreviewImageToOrderDtfDetails extends Migration
{
    public function up()
    {
        $this->forge->addColumn('order_dtf_details', [
            'preview_image' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'catatan',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn(
            'order_dtf_details',
            'preview_image'
        );
    }
}