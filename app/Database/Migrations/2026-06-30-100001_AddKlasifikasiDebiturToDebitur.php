<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddKlasifikasiDebiturToDebitur extends Migration
{
    public function up()
    {
        $this->forge->addColumn('debitur', [
            'klasifikasi_debitur' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'after'      => 'nama_lengkap',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('debitur', 'klasifikasi_debitur');
    }
}
