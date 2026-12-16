<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPrintCountsToProductionPrintRuns extends Migration
{
    public function up()
    {
        $this->forge->addColumn('production_print_runs', [
            'target_count' => [
                'type'       => 'INT',
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'target_meter',
            ],
            'printed_count' => [
                'type'       => 'INT',
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'target_count',
            ],
        ]);

        // Backfill histori lama hanya jika meter tepat mewakili jumlah utuh.
        // Baris yang tidak bisa dikonversi tetap utuh sebagai histori meter lama.
        $this->db->query("
            UPDATE production_print_runs pr
            INNER JOIN order_dtf_details d ON d.id = pr.order_dtf_detail_id
            SET pr.target_count = ROUND(pr.target_meter / d.layout),
                pr.printed_count = ROUND(pr.printed_meter / d.layout)
            WHERE d.layout > 0
              AND ABS(pr.target_meter - (ROUND(pr.target_meter / d.layout) * d.layout)) < 0.01
              AND ABS(pr.printed_meter - (ROUND(pr.printed_meter / d.layout) * d.layout)) < 0.01
        ");

        // Tutup sesi uji lama yang belum mencatat hasil cetak; histori tetap disimpan.
        $this->db->query("
            UPDATE production_print_runs
            SET status = 'selesai', finished_at = COALESCE(finished_at, NOW())
            WHERE status = 'berjalan'
              AND target_count IS NULL
              AND COALESCE(printed_meter, 0) = 0
        ");
    }

    public function down()
    {
        $this->forge->dropColumn('production_print_runs', ['target_count', 'printed_count']);
    }
}
