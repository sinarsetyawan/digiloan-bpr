<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTenorRekomendasiToMakTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('mak', [
            'tenor_rekomendasi' => [
                'type'       => 'INT',
                'constraint' => 5,
                'default'    => 0,
                'after'      => 'plafond_direkomendasikan',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('mak', 'tenor_rekomendasi');
    }
}
