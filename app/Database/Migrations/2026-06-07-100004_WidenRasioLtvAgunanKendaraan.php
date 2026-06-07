<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class WidenRasioLtvAgunanKendaraan extends Migration
{
    public function up()
    {
        // LTV dapat > 999,99% bila plafond ≫ nilai taksasi. Samakan dgn detail_agunan_tanah (DECIMAL 10,2).
        $this->forge->modifyColumn('detail_agunan_kendaraan', [
            'rasio_ltv' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
        ]);
    }

    public function down()
    {
        $this->forge->modifyColumn('detail_agunan_kendaraan', [
            'rasio_ltv' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
        ]);
    }
}
