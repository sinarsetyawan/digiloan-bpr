<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStatusHistoryTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'pengajuan_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'status_from'  => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'status_to'    => ['type' => 'VARCHAR', 'constraint' => 30],
            'catatan'      => ['type' => 'TEXT', 'null' => true],
            'changed_by'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'changed_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('pengajuan_id');
        $this->forge->createTable('s_status_history');
    }

    public function down()
    {
        $this->forge->dropTable('s_status_history');
    }
}
