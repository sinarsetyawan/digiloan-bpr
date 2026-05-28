<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEmergencyContactTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'pengajuan_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nama'         => ['type' => 'VARCHAR', 'constraint' => 200],
            'alamat'       => ['type' => 'TEXT', 'null' => true],
            'no_hp'        => ['type' => 'VARCHAR', 'constraint' => 25],
            'hubungan'     => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Keluarga'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('pengajuan_id');
        $this->forge->addForeignKey('pengajuan_id', 's_pengajuan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('s_emergency_contact');
    }

    public function down()
    {
        $this->forge->dropTable('s_emergency_contact');
    }
}
