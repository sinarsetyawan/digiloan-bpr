<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWilayahTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'code' => ['type' => 'VARCHAR', 'constraint' => 10],
            'nama' => ['type' => 'VARCHAR', 'constraint' => 150],
        ]);
        $this->forge->addKey('code', true); // primary key
        $this->forge->createTable('wilayah', true);
    }

    public function down()
    {
        $this->forge->dropTable('wilayah', true);
    }
}
