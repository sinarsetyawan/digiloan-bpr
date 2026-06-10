<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddHargaSatuanToDetailAgunanBangunan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('detail_agunan_bangunan', [
            'biaya_standar_m2' => [
                'type'       => 'BIGINT',
                'constraint' => 20,
                'default'    => 0,
                'after'      => 'luas_total',
            ],
            'harga_satuan_lt1' => [
                'type'       => 'BIGINT',
                'constraint' => 20,
                'default'    => 0,
                'after'      => 'biaya_standar_m2',
            ],
            'harga_satuan_lt2' => [
                'type'       => 'BIGINT',
                'constraint' => 20,
                'default'    => 0,
                'after'      => 'harga_satuan_lt1',
            ],
            'harga_satuan_lt3' => [
                'type'       => 'BIGINT',
                'constraint' => 20,
                'default'    => 0,
                'after'      => 'harga_satuan_lt2',
            ],
            'volume_total' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => 0,
                'after'      => 'harga_satuan_lt3',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('detail_agunan_bangunan', [
            'biaya_standar_m2', 'harga_satuan_lt1', 'harga_satuan_lt2', 'harga_satuan_lt3', 'volume_total',
        ]);
    }
}
