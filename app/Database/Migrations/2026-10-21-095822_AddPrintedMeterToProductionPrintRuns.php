<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPrintedMeterToProductionPrintRuns extends Migration
{
    public function up()
    {
        $this->forge->addColumn('production_print_runs', [
            'printed_meter' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0,
                'after'      => 'target_meter',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn(
            'production_print_runs',
            'printed_meter'
        );
    }
}
