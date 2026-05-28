<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMasterCabangTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kode_cabang'  => ['type' => 'VARCHAR', 'constraint' => 10, 'unique' => true],
            'nama_cabang'  => ['type' => 'VARCHAR', 'constraint' => 150],
            'alamat'       => ['type' => 'TEXT', 'null' => true],
            'is_active'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('s_master_cabang');
    }

    public function down()
    {
        $this->forge->dropTable('s_master_cabang');
    }
}
