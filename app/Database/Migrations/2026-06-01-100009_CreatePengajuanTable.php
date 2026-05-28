<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePengajuanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'no_aplikasi'         => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'unique' => true],
            'debitur_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'cabang_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'produk_kredit_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'status'              => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'DRAFT',
            ],
            'plafond_diajukan'    => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'tenor_bulan'         => ['type' => 'INT', 'constraint' => 5, 'default' => 12],
            'tujuan_kredit'       => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'Modal Usaha'],
            'narasi_tujuan'       => ['type' => 'TEXT', 'null' => true],
            'created_by'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'assigned_analis_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'assigned_pimpinan_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'submitted_at'        => ['type' => 'DATETIME', 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('debitur_id');
        $this->forge->addKey('cabang_id');
        $this->forge->addKey('status');
        $this->forge->createTable('s_pengajuan');
    }

    public function down()
    {
        $this->forge->dropTable('s_pengajuan');
    }
}
