<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateParameterSistemTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'param_key'   => ['type' => 'VARCHAR', 'constraint' => 100, 'unique' => true],
            'param_value' => ['type' => 'VARCHAR', 'constraint' => 255],
            'param_type'  => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'text'],
            'keterangan'  => ['type' => 'TEXT', 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('s_parameter_sistem');
    }

    public function down()
    {
        $this->forge->dropTable('s_parameter_sistem');
    }
}
