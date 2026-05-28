<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSertifikatAgunanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'detail_agunan_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'urutan'            => ['type' => 'INT', 'constraint' => 2, 'default' => 1],
            'jenis_sertifikat'  => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'no_sertifikat'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'nama_pemegang_hak' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'tanggal_sertifikat'=> ['type' => 'DATE', 'null' => true],
            'tgl_berakhir'      => ['type' => 'DATE', 'null' => true],
            'luas_tanah'        => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('detail_agunan_id');
        $this->forge->createTable('sertifikat_agunan');
    }

    public function down()
    {
        $this->forge->dropTable('sertifikat_agunan');
    }
}
