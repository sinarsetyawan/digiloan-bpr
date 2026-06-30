<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAsesmenInstallmentTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'pengajuan_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'lembaga'          => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'nominal_angsuran' => ['type' => 'BIGINT', 'null' => true],
            'tgl_jatuh_tempo'  => ['type' => 'DATE', 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('pengajuan_id');
        $this->forge->addForeignKey('pengajuan_id', 'pengajuan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('asesmen_installment');
    }

    public function down()
    {
        $this->forge->dropTable('asesmen_installment');
    }
}
