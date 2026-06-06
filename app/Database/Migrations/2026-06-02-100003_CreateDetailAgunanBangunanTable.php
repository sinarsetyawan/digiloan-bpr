<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDetailAgunanBangunanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'agunan_id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'konstruksi'              => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'lantai'                  => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'dinding'                 => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'partisi'                 => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'langit_langit'           => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'pintu'                   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'jendela'                 => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'atap'                    => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'pengecatan'              => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'luas_lt1'                => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'luas_lt2'                => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'luas_lt3'                => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'luas_total'              => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'biaya_baru_m2'           => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'rcn'                     => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'umur_ekonomis'           => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'tahun_dibangun'          => ['type' => 'INT', 'constraint' => 4, 'null' => true],
            'tahun_renovasi'          => ['type' => 'INT', 'constraint' => 4, 'null' => true],
            'persen_pemeliharaan'     => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'nilai_sisa_lama'         => ['type' => 'DECIMAL', 'constraint' => '6,4', 'default' => 0],
            'nilai_sisa_baru'         => ['type' => 'DECIMAL', 'constraint' => '6,4', 'default' => 0],
            'persen_luas_lama'        => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'persen_luas_renovasi'    => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'persen_penyusutan'       => ['type' => 'DECIMAL', 'constraint' => '6,4', 'default' => 0],
            'nilai_pasar_bangunan'    => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'nilai_pasar_bangunan_m2' => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'created_at'              => ['type' => 'DATETIME', 'null' => true],
            'updated_at'              => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('agunan_id');
        $this->forge->createTable('detail_agunan_bangunan');
    }

    public function down()
    {
        $this->forge->dropTable('detail_agunan_bangunan');
    }
}
