<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAsesmenInstallmentToPengajuan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('pengajuan', [
            'asesmen_lembaga'          => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'narasi_tujuan'],
            'asesmen_nominal_angsuran' => ['type' => 'BIGINT', 'null' => true, 'after' => 'asesmen_lembaga'],
            'asesmen_tgl_jatuh_tempo'  => ['type' => 'DATE', 'null' => true, 'after' => 'asesmen_nominal_angsuran'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('pengajuan', ['asesmen_lembaga', 'asesmen_nominal_angsuran', 'asesmen_tgl_jatuh_tempo']);
    }
}
