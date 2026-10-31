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

        // Raw SQL tidak otomatis kena DBPrefix seperti Forge — terapkan manual via prefixTable()
        // supaya index tetap dibuat di tabel yang benar saat DBPrefix diisi (mis. grup 'tests').
        $table = $this->db->prefixTable('debitur_history');
        $this->db->query("CREATE INDEX IF NOT EXISTS idx_debitur_history_pengajuan ON {$table}(pengajuan_id, changed_at DESC)");
    }

    public function down(): void
    {
        $this->db->query('DROP INDEX IF EXISTS idx_debitur_history_pengajuan');
        $this->forge->dropColumn('debitur_history', 'pengajuan_id');
    }
}
