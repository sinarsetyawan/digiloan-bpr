<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePasanganDebiturTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'debitur_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nama'          => ['type' => 'VARCHAR', 'constraint' => 200],
            'nik_pasangan'  => ['type' => 'VARCHAR', 'constraint' => 16, 'null' => true],
            'tempat_lahir'  => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'tanggal_lahir' => ['type' => 'DATE', 'null' => true],
            'alamat'        => ['type' => 'TEXT', 'null' => true],
            'no_hp'         => ['type' => 'VARCHAR', 'constraint' => 25, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('debitur_id');
        $this->forge->addForeignKey('debitur_id', 's_debitur', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('s_pasangan_debitur');
    }

    public function down()
    {
        $this->forge->dropTable('s_pasangan_debitur');
    }
}
