<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDebiturTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nik'                  => ['type' => 'VARCHAR', 'constraint' => 16, 'unique' => true],
            'no_kk'                => ['type' => 'VARCHAR', 'constraint' => 16, 'null' => true],
            'nama_lengkap'         => ['type' => 'VARCHAR', 'constraint' => 200],
            'alamat'               => ['type' => 'TEXT'],
            'no_telp'              => ['type' => 'VARCHAR', 'constraint' => 25, 'null' => true],
            'no_hp'                => ['type' => 'VARCHAR', 'constraint' => 25],
            'jenis_kelamin'        => ['type' => 'VARCHAR', 'constraint' => 1],
            'status_perkawinan'    => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Belum Kawin'],
            'tempat_lahir'         => ['type' => 'VARCHAR', 'constraint' => 100],
            'tanggal_lahir'        => ['type' => 'DATE'],
            'pendidikan'           => ['type' => 'VARCHAR', 'constraint' => 5, 'null' => true],
            'nama_ibu'             => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'status_tempat_tinggal' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'jenis_usaha_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'jenis_usaha_text'     => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'alamat_usaha'         => ['type' => 'TEXT', 'null' => true],
            'created_by'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
            'updated_at'           => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('jenis_usaha_id');
        $this->forge->addKey('created_by');
        $this->forge->createTable('s_debitur');
    }

    public function down()
    {
        $this->forge->dropTable('s_debitur');
    }
}
