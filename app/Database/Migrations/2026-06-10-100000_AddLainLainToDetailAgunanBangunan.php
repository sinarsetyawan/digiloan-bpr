<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLainLainToDetailAgunanBangunan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('detail_agunan_bangunan', [
            'persen_lain' => [
                'type'       => 'DECIMAL',
                'constraint' => '5,4',
                'default'    => 0,
                'after'      => 'persen_pemeliharaan',
            ],
            'nilai_pasar_bangunan_m2_bulat' => [
                'type'       => 'BIGINT',
                'constraint' => 20,
                'default'    => 0,
                'after'      => 'nilai_pasar_bangunan_m2',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('detail_agunan_bangunan', ['persen_lain', 'nilai_pasar_bangunan_m2_bulat']);
    }
}
