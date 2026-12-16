<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveObsoleteDtfPreparationTimestamps extends Migration
{
    public function up()
    {
        // Status persiapan Setting Gambar dan Layout sekarang berada
        // di tabel orders. Timestamp lama di detail DTF tidak dipakai.
        $this->forge->dropColumn('order_dtf_details', [
            'setting_at',
            'layout_at',
        ]);
    }

    public function down()
    {
        // Rollback hanya mengembalikan struktur kolom; nilai lama
        // tidak dapat dipulihkan setelah kolom dihapus.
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
        ]);
    }
}
