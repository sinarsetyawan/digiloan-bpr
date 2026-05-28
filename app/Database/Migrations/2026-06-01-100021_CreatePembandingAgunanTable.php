<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePembandingAgunanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'detail_agunan_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'urutan'                => ['type' => 'INT', 'constraint' => 2, 'default' => 1],
            'alamat'                => ['type' => 'TEXT', 'null' => true],
            'jarak'                 => ['type' => 'DECIMAL', 'constraint' => '8,2', 'default' => 0],
            'nama_yang_dihubungi'   => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'no_telepon'            => ['type' => 'VARCHAR', 'constraint' => 25, 'null' => true],
            'luas_tanah'            => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'luas_bangunan'         => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'jenis_sertifikat'      => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'harga_penawaran'       => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'created_at'            => ['type' => 'DATETIME', 'null' => true],
            'updated_at'            => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('detail_agunan_id');
        $this->forge->createTable('pembanding_agunan');
    }

    public function down()
    {
        $this->forge->dropTable('pembanding_agunan');
    }
}
