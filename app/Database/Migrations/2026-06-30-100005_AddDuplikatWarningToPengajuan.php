<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDuplikatWarningToPengajuan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('pengajuan', [
            'duplikat_warning'      => ['type' => 'SMALLINT', 'default' => 0, 'after' => 'status'],
            'duplikat_warning_note' => ['type' => 'TEXT', 'null' => true, 'after' => 'duplikat_warning'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('pengajuan', ['duplikat_warning', 'duplikat_warning_note']);
    }
}
