<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'username'     => 'admin',
                'email'        => 'admin@bpr.kreditur.id',
                'password'     => password_hash('admin123', PASSWORD_BCRYPT),
                'nama_lengkap' => 'Administrator',
                'role'         => 'admin',
                'is_active'    => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'username'     => 'staff',
                'email'        => 'staff@bpr.kreditur.id',
                'password'     => password_hash('staff123', PASSWORD_BCRYPT),
                'nama_lengkap' => 'Staff Kreditur',
                'role'         => 'staff',
                'is_active'    => 1,
                'created_at'   => date('Y-m-d H:i:s'),
                'updated_at'   => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('s_users')->insertBatch($data);
    }
}
