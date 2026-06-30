<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReviewPenilaianTables extends Migration
{
    public function up()
    {
        // Penilaian per pengajuan per jenjang Kantor Pusat
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'pengajuan_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'jenjang'            => ['type' => 'VARCHAR', 'constraint' => 30], // admin|reviewer|pejabat_risk|pejabat_bisnis
            'penilai_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'plafond'            => ['type' => 'BIGINT', 'constraint' => 20, 'null' => true],
            'tenor'              => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'rekomendasi_analisa'=> ['type' => 'TEXT', 'null' => true],
            'catatan_syarat'     => ['type' => 'TEXT', 'null' => true],
            'total_skor'         => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'kategori'           => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'keputusan'          => ['type' => 'VARCHAR', 'constraint' => 20], // LANJUT|REJECT|RETURN
            'created_at'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('pengajuan_id');
        $this->forge->createTable('review_penilaian');

        // Snapshot skor tiap item checklist saat dinilai
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'penilaian_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'modul_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'checklist_item_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'skor'               => ['type' => 'TINYINT', 'constraint' => 2, 'default' => 0],
            'keterangan'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('penilaian_id');
        $this->forge->createTable('review_penilaian_item');
    }

    public function down()
    {
        $this->forge->dropTable('review_penilaian_item');
        $this->forge->dropTable('review_penilaian');
    }
}
