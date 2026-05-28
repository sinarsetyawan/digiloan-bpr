<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAnalisaKunjunganTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'pengajuan_id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'analis_id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            // OTS
            'nama_yang_ditemui'         => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'hubungan_pemohon'          => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            // Profil Usaha
            'nama_usaha'                => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'bidang_usaha'              => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'lama_usaha_tahun'          => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'lama_usaha_bulan'          => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'status_tempat_usaha'       => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'kondisi_usaha'             => ['type' => 'TEXT', 'null' => true],
            'siklus_usaha'              => ['type' => 'TEXT', 'null' => true],
            // Rekomendasi Fasilitas
            'produk_kredit_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'plafond_rekomendasi'       => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'bunga_tahun'               => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'tenor_rekomendasi'         => ['type' => 'INT', 'constraint' => 5, 'default' => 0],
            'angsuran_per_bulan'        => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            // Cache total angsuran berjalan (sum dari fasilitas_kredit_berjalan)
            'total_angsuran_berjalan'   => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'created_at'                => ['type' => 'DATETIME', 'null' => true],
            'updated_at'                => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('pengajuan_id');
        $this->forge->createTable('analisa_kunjungan');
    }

    public function down()
    {
        $this->forge->dropTable('analisa_kunjungan');
    }
}
