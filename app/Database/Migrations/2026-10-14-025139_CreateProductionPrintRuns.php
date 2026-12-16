<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductionPrintRuns extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],

            'order_dtf_detail_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],

            'target_meter' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
            ],

            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'berjalan',
            ],

            'started_by' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],

            'started_at' => [
                'type' => 'DATETIME',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('order_dtf_detail_id');
        $this->forge->addKey('started_by');

        $this->forge->createTable('production_print_runs');

        // Relasi ke detail cetakan
        $this->db->query("
            ALTER TABLE production_print_runs
            ADD CONSTRAINT fk_print_runs_detail
            FOREIGN KEY (order_dtf_detail_id)
            REFERENCES order_dtf_details(id)
            ON DELETE RESTRICT
            ON UPDATE CASCADE
        ");

        // Relasi ke user yang memulai sesi cetak
        $this->db->query("
            ALTER TABLE production_print_runs
            ADD CONSTRAINT fk_print_runs_user
            FOREIGN KEY (started_by)
            REFERENCES users(id)
            ON DELETE RESTRICT
            ON UPDATE CASCADE
        ");
    }

    public function down()
    {
        $this->db->query("
            ALTER TABLE production_print_runs
            DROP FOREIGN KEY fk_print_runs_user
        ");

        $this->db->query("
            ALTER TABLE production_print_runs
            DROP FOREIGN KEY fk_print_runs_detail
        ");

        $this->forge->dropTable('production_print_runs');
    }
}
