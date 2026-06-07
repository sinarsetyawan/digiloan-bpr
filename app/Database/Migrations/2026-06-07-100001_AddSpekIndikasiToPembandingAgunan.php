<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSpekIndikasiToPembandingAgunan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('pembanding_agunan', [
            'kondisi_tanah'              => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'after' => 'letak_tanah'],
            'peruntukan'                 => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'after' => 'kondisi_tanah'],
            'indikasi_nilai_properti'    => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'indikasi_pasar_bangunan_m2' => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'indikasi_pasar_bangunan'    => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'indikasi_nilai_tanah'       => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'indikasi_nilai_tanah_m2'    => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('pembanding_agunan', [
            'kondisi_tanah', 'peruntukan',
            'indikasi_nilai_properti', 'indikasi_pasar_bangunan_m2',
            'indikasi_pasar_bangunan', 'indikasi_nilai_tanah', 'indikasi_nilai_tanah_m2',
        ]);
    }
}
