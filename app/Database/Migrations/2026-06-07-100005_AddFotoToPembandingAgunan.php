<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFotoToPembandingAgunan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('pembanding_agunan', [
            'foto_path' => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true, 'after' => 'nilai_indikasi_tanah_m2'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('pembanding_agunan', ['foto_path']);
    }
}
