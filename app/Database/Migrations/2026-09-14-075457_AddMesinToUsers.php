<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMesinToUsers extends Migration
{
    public function up()
    {
        // Tambahkan kolom mesin_id ke tabel users
        $this->forge->addColumn('users', [
            'mesin_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
                'null'     => true,
                'after'    => 'role',
            ],
        ]);

        // Tambahkan index
        $this->db->query("
            ALTER TABLE users
            ADD INDEX idx_users_mesin_id (mesin_id)
        ");

        // Tambahkan foreign key
        $this->db->query("
            ALTER TABLE users
            ADD CONSTRAINT fk_users_mesin
            FOREIGN KEY (mesin_id)
            REFERENCES master_mesin(id)
            ON DELETE RESTRICT
            ON UPDATE CASCADE
        ");
    }

    public function down()
    {
        // Hapus foreign key
        $this->db->query("
            ALTER TABLE users
            DROP FOREIGN KEY fk_users_mesin
        ");

        // Hapus index
        $this->db->query("
            ALTER TABLE users
            DROP INDEX idx_users_mesin_id
        ");

        // Hapus kolom mesin_id
        $this->forge->dropColumn('users', 'mesin_id');
    }
}
