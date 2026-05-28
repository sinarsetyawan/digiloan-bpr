<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMasterProdukKreditTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kode'                 => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true],
            'nama'                 => ['type' => 'VARCHAR', 'constraint' => 150],
            'bunga_default_tahun'  => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'tenor_max_bulan'      => ['type' => 'INT', 'constraint' => 5, 'default' => 12],
            'plafond_max'          => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'is_active'            => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
            'updated_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('s_master_produk_kredit');
    }

    public function down()
    {
        $this->forge->dropTable('s_master_produk_kredit');
    }
}
