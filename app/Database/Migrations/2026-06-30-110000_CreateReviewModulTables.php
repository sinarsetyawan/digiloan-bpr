<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReviewModulTables extends Migration
{
    public function up()
    {
        // Modul penilaian "Kualitas Analisa" (dikonfigurasi Admin) — mis. A..E
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kode'       => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'nama'       => ['type' => 'VARCHAR', 'constraint' => 200],
            'bobot'      => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'urutan'     => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'is_active'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('review_modul');

        // Item checklist per modul (skor 1-5, dinamis tambah/kurang)
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'modul_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'teks'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'urutan'     => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'is_active'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('modul_id');
        $this->forge->createTable('review_checklist_item');
    }

    public function down()
    {
        $this->forge->dropTable('review_checklist_item');
        $this->forge->dropTable('review_modul');
    }
}
