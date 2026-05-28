<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePbgAgunanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'detail_agunan_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'no_pbg'                => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'nama_di_pbg'           => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'tanggal_pbg'           => ['type' => 'DATE', 'null' => true],
            'luas_bangunan_pbg'     => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'luas_bangunan_aktual'  => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'luas_tanah_pbg'        => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'luas_tanah_sertifikat' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'created_at'            => ['type' => 'DATETIME', 'null' => true],
            'updated_at'            => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('detail_agunan_id');
        $this->forge->createTable('pbg_agunan');
    }

    public function down()
    {
        $this->forge->dropTable('pbg_agunan');
    }
}
