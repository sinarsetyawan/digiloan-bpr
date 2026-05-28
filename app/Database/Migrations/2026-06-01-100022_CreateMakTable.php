<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMakTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'pengajuan_id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'analis_id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'rekomendasi_analis'        => ['type' => 'TEXT', 'null' => true],
            'catatan_syarat'            => ['type' => 'TEXT', 'null' => true],
            'plafond_direkomendasikan'  => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'status'                    => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'draft'],
            'submitted_at'              => ['type' => 'DATETIME', 'null' => true],
            'created_at'                => ['type' => 'DATETIME', 'null' => true],
            'updated_at'                => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('pengajuan_id');
        $this->forge->createTable('mak');
    }

    public function down()
    {
        $this->forge->dropTable('mak');
    }
}
