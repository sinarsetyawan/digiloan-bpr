<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAuditTrailTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'table_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'record_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'action'     => ['type' => 'VARCHAR', 'constraint' => 20],
            'old_data'   => ['type' => 'JSON', 'null' => true],
            'new_data'   => ['type' => 'JSON', 'null' => true],
            'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'user_agent' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addKey(['table_name', 'record_id']);
        $this->forge->createTable('s_audit_trail');
    }

    public function down()
    {
        $this->forge->dropTable('s_audit_trail');
    }
}
