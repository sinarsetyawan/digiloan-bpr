<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DropCadanganFromPembandingAgunan extends Migration
{
    public function up()
    {
        $this->forge->dropColumn('pembanding_agunan', [
            'adj_cadangan1', 'adj_cadangan2', 'adj_cadangan3', 'adj_cadangan4',
        ]);
    }

    public function down()
    {
        $this->forge->addColumn('pembanding_agunan', [
            'adj_cadangan1' => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_cadangan2' => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_cadangan3' => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_cadangan4' => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
        ]);
    }
}
