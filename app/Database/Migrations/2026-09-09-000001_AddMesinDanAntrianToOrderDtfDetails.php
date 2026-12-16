<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMesinDanAntrianToOrderDtfDetails extends Migration
{
    public function up()
    {
        // Buat tabel master_mesin
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_mesin' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['aktif', 'nonaktif'],
                'default'    => 'aktif',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('master_mesin', true);

        // Seed mesin awal tanpa membuat data duplikat
        $now = date('Y-m-d H:i:s');

        $mesinAwal = ['Mesin 1', 'Mesin 2'];

        foreach ($mesinAwal as $namaMesin) {
            $exists = $this->db->table('master_mesin')
                ->where('nama_mesin', $namaMesin)
                ->countAllResults();

            if ($exists === 0) {
                $this->db->table('master_mesin')->insert([
                    'nama_mesin' => $namaMesin,
                    'status'     => 'aktif',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        // Tambahkan kolom mesin dan antrian ke detail DTF
        $this->forge->addColumn('order_dtf_details', [
            'mesin_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
                'null'     => true,
                'after'    => 'catatan',
            ],
            'nomor_antrian' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
            ],
            'queue_date' => [ 'type' => 'DATE', 'null' => true,],
        ]);

        // Tambahkan index dan foreign key
        $this->db->query("
            ALTER TABLE order_dtf_details
            ADD UNIQUE INDEX idx_order_dtf_queue (mesin_id, queue_date, nomor_antrian),
            ADD CONSTRAINT fk_order_dtf_details_mesin
            FOREIGN KEY (mesin_id)
            REFERENCES master_mesin(id)
            ON DELETE RESTRICT
            ON UPDATE CASCADE
        ");
    }

    public function down()
    {
        // Hapus foreign key dan index terlebih dahulu
        $this->db->query("
            ALTER TABLE order_dtf_details
            DROP FOREIGN KEY fk_order_dtf_details_mesin,
            DROP INDEX idx_order_dtf_queue
        ");

        // Hapus kolom mesin dan antrian
        $this->forge->dropColumn('order_dtf_details', [
            'mesin_id',
            'nomor_antrian',
            'queue_date'
        ]);

        // Hapus tabel master mesin
        $this->forge->dropTable('master_mesin', true);
    }
}
