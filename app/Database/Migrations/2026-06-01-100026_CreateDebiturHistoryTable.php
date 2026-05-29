<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDebiturHistoryTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'debitur_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => false,
            ],
            'action' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => false,
            ],
            'snapshot_data' => [
                'type' => 'TEXT',
                'null' => false,
            ],
            'changed_by' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => false,
            ],
            'changed_at' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey(['debitur_id', 'changed_at']);
        $this->forge->createTable('debitur_history', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('debitur_history', true);
    }
}
