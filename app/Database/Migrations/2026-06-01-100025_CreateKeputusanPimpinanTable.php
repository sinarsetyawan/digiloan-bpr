<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKeputusanPimpinanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'mak_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'pengajuan_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'pimpinan_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'keputusan'         => ['type' => 'VARCHAR', 'constraint' => 20],  // APPROVED / REJECTED / RETURN
            'nominal_disetujui' => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'alasan'            => ['type' => 'TEXT', 'null' => true],
            'catatan_tambahan'  => ['type' => 'TEXT', 'null' => true],
            'pin_verified'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'ip_address'        => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'user_agent'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'tgl_keputusan'     => ['type' => 'DATETIME', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('pengajuan_id');
        $this->forge->addKey('pimpinan_id');
        $this->forge->createTable('keputusan_pimpinan');
    }

    public function down()
    {
        $this->forge->dropTable('keputusan_pimpinan');
    }
}
