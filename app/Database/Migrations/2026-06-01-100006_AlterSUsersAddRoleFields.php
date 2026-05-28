<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use Config\Database;

class AlterSUsersAddRoleFields extends Migration
{
    public function up()
    {
        $db = Database::connect();

        $columns = [
            'cabang_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'role',
            ],
            'pin' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'password',
            ],
            'is_blacklisted' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'after'      => 'is_active',
            ],
        ];

        foreach ($columns as $name => $def) {
            if (! $db->fieldExists($name, 's_users')) {
                $this->forge->addColumn('s_users', [$name => $def]);
            }
        }
    }

    public function down()
    {
        $db = Database::connect();
        foreach (['cabang_id', 'pin', 'is_blacklisted'] as $col) {
            if ($db->fieldExists($col, 's_users')) {
                $this->forge->dropColumn('s_users', $col);
            }
        }
    }
}
