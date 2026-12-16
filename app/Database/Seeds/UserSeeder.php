<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            [
                'username'  => 'Owner',
                'password'  => password_hash('Markonah24', PASSWORD_DEFAULT),
                'name'      => 'Owner',
                'role'      => 'owner',
                'is_active' => true,
            ],
            [
                'username'  => 'Darda',
                'password'  => password_hash('Admin010101', PASSWORD_DEFAULT),
                'name'      => 'Darda',
                'role'      => 'admin',
                'is_active' => true,
            ],
            [
                'username'  => 'Rangga',
                'password' => password_hash('Admin020202', PASSWORD_DEFAULT),
                'name'      => 'Rangga',
                'role'      => 'admin',
                'is_active' => true,
            ],
            [
                'username'  => 'Rizki',
                'password' => password_hash('Admin050505', PASSWORD_DEFAULT),
                'name'      => 'Rizki',
                'role'      => 'admin',
                'is_active' => true,
            ],
            [
                'username'  => 'Rifa',
                'password' => password_hash('Operator010101', PASSWORD_DEFAULT),
                'name'      => 'Rifa',
                'role'      => 'operator',
                'is_active' => true,
            ],
            [
                'username'  => 'Rohman',
                'password' => password_hash('Operator020202', PASSWORD_DEFAULT),
                'name'      => 'Rohman',
                'role'      => 'operator',
                'is_active' => true,
            ],
            [
                'username'  => 'Gudang',
                'password' => password_hash('Gudang010101', PASSWORD_DEFAULT),
                'name'      => 'Gudang',
                'role'      => 'gudang',
                'is_active' => true,
            ],
        ];

        $this->db->table('users')->insertBatch($users);
    }
}