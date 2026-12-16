<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterOrderDtfDetailJasa extends Migration
{
    public function up()
    {
        // Ubah tipe harga
        $this->forge->modifyColumn('order_dtf_detail_jasa', [
            'harga' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0,
            ],
        ]);

        // Tambahkan kolom jasa baru
        $this->forge->addColumn('order_dtf_detail_jasa', [
            'master_jasa_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'after'      => 'order_dtf_detail_id',
            ],

            'jumlah' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'default'    => 1,
                'after'      => 'master_jasa_id',
            ],

            'total' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0,
                'after'      => 'harga',
            ],
        ]);

        // Hapus kolom jasa_id lama
        $this->forge->dropColumn(
            'order_dtf_detail_jasa',
            'jasa_id'
        );

        // Tambahkan index master_jasa_id
        $this->db->query("
            ALTER TABLE order_dtf_detail_jasa
            ADD INDEX idx_order_dtf_jasa_master (master_jasa_id)
        ");

        // Relasi ke detail cetakan
        $this->db->query("
            ALTER TABLE order_dtf_detail_jasa
            ADD CONSTRAINT fk_dtf_jasa_detail
            FOREIGN KEY (order_dtf_detail_id)
            REFERENCES order_dtf_details(id)
            ON DELETE RESTRICT
            ON UPDATE CASCADE
        ");

        // Relasi ke master jasa
        $this->db->query("
            ALTER TABLE order_dtf_detail_jasa
            ADD CONSTRAINT fk_dtf_jasa_master
            FOREIGN KEY (master_jasa_id)
            REFERENCES master_jasa(id)
            ON DELETE RESTRICT
            ON UPDATE CASCADE
        ");
    }

    public function down()
    {
        // Hapus Foreign Key terlebih dahulu
        $this->db->query("
            ALTER TABLE order_dtf_detail_jasa
            DROP FOREIGN KEY fk_dtf_jasa_master
        ");

        $this->db->query("
            ALTER TABLE order_dtf_detail_jasa
            DROP FOREIGN KEY fk_dtf_jasa_detail
        ");

        // Hapus index master_jasa_id
        $this->db->query("
            ALTER TABLE order_dtf_detail_jasa
            DROP INDEX idx_order_dtf_jasa_master
        ");

        // Kembalikan kolom jasa_id lama
        $this->forge->addColumn('order_dtf_detail_jasa', [
            'jasa_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'after'      => 'order_dtf_detail_id',
            ],
        ]);

        // Hapus kolom baru
        $this->forge->dropColumn(
            'order_dtf_detail_jasa',
            [
                'master_jasa_id',
                'jumlah',
                'total',
            ]
        );

        // Kembalikan tipe harga sebelumnya
        $this->forge->modifyColumn('order_dtf_detail_jasa', [
            'harga' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0,
            ],
        ]);

        // Kembalikan index jasa_id lama
        $this->db->query("
            ALTER TABLE order_dtf_detail_jasa
            ADD INDEX jasa_id (jasa_id)
        ");
    }
}
