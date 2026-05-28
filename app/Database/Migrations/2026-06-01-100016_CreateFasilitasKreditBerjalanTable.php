<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFasilitasKreditBerjalanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'analisa_kunjungan_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'nama_bank'             => ['type' => 'VARCHAR', 'constraint' => 150],
            'plafond'               => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'jangka_waktu'          => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'angsuran_bulan'        => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'created_at'            => ['type' => 'DATETIME', 'null' => true],
            'updated_at'            => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('analisa_kunjungan_id');
        $this->forge->createTable('fasilitas_kredit_berjalan');
    }

    public function down()
    {
        $this->forge->dropTable('fasilitas_kredit_berjalan');
    }
}
