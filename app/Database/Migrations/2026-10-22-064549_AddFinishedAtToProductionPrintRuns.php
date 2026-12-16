<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFinishedAtToProductionPrintRuns extends Migration
{
    public function up()
    {
        $this->forge->addColumn('production_print_runs', [
            'finished_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'default' => null,
                'after' => 'started_at',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn(
            'production_print_runs',
            'finished_at'
        );
    }
}
