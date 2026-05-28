<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAgunanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'pengajuan_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'jenis_agunan'  => ['type' => 'VARCHAR', 'constraint' => 50],
            'jumlah'        => ['type' => 'INT', 'constraint' => 5, 'default' => 1],
            'nilai_taksasi' => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'created_by'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('pengajuan_id');
        $this->forge->createTable('agunan');
    }

    public function down()
    {
        $this->forge->dropTable('agunan');
    }
}
