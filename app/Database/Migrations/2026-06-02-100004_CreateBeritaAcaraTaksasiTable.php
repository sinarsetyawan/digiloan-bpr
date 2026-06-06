<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBeritaAcaraTaksasiTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'agunan_id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'tanggal_ba'             => ['type' => 'DATE', 'null' => true],
            'pelaksana_analis'       => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'kepala_unit'            => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'pendamping'             => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'hubungan_pemilik'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'tujuan_fasilitas'       => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'no_surat_permohonan'    => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'tgl_surat'              => ['type' => 'DATE', 'null' => true],
            'asumsi_syarat'          => ['type' => 'TEXT', 'null' => true],
            'kesimpulan_rekomendasi' => ['type' => 'TEXT', 'null' => true],
            'created_at'             => ['type' => 'DATETIME', 'null' => true],
            'updated_at'             => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('agunan_id');
        $this->forge->createTable('berita_acara_taksasi');
    }

    public function down()
    {
        $this->forge->dropTable('berita_acara_taksasi');
    }
}
