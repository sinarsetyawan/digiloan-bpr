<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPenilaiToDetailAgunanTanah extends Migration
{
    public function up()
    {
        $this->forge->addColumn('detail_agunan_tanah', [
            'nama_penilai'   => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true, 'after' => 'agunan_id'],
            'tanggal_survey' => ['type' => 'DATE', 'null' => true],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('detail_agunan_tanah', ['nama_penilai', 'tanggal_survey']);
    }
}
