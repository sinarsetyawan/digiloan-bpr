<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRatioRpcToAnalisaKeuangan extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('analisa_keuangan', [
            'ratio_rpc' => [
                'type'    => 'DECIMAL',
                'constraint' => '8,2',
                'null'    => false,
                'default' => 0,
                'after'   => 'rpc',
            ],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('analisa_keuangan', 'ratio_rpc');
    }
}
