<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNarasiUsahaToPengajuan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('pengajuan', [
            'narasi_penggunaan_dana' => ['type' => 'TEXT', 'null' => true, 'after' => 'narasi_tujuan'],
            'narasi_lama_usaha'      => ['type' => 'TEXT', 'null' => true, 'after' => 'narasi_penggunaan_dana'],
            'narasi_usaha_dibangun'  => ['type' => 'TEXT', 'null' => true, 'after' => 'narasi_lama_usaha'],
            'narasi_kondisi_prospek' => ['type' => 'TEXT', 'null' => true, 'after' => 'narasi_usaha_dibangun'],
            'narasi_karakter'        => ['type' => 'TEXT', 'null' => true, 'after' => 'narasi_kondisi_prospek'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('pengajuan', [
            'narasi_penggunaan_dana', 'narasi_lama_usaha', 'narasi_usaha_dibangun',
            'narasi_kondisi_prospek', 'narasi_karakter',
        ]);
    }
}
