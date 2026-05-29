<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPengajuanIdToDebiturHistory extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('debitur_history', [
            'pengajuan_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
                'after'    => 'debitur_id',
            ],
        ]);

        $this->db->query('CREATE INDEX IF NOT EXISTS idx_debitur_history_pengajuan ON debitur_history(pengajuan_id, changed_at DESC)');
    }

    public function down(): void
    {
        $this->db->query('DROP INDEX IF EXISTS idx_debitur_history_pengajuan');
        $this->forge->dropColumn('debitur_history', 'pengajuan_id');
    }
}
