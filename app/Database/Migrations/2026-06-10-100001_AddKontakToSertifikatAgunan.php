<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddKontakToSertifikatAgunan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('sertifikat_agunan', [
            'no_telp_pemegang_hak'  => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true, 'after' => 'nama_pemegang_hak'],
            'hubungan_pemegang_hak' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'no_telp_pemegang_hak'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('sertifikat_agunan', ['no_telp_pemegang_hak', 'hubungan_pemegang_hak']);
    }
}
