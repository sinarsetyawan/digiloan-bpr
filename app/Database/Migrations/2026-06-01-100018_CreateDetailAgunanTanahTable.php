<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDetailAgunanTanahTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'agunan_id'                 => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'tanggal_pemeriksaan'       => ['type' => 'DATE', 'null' => true],
            // Identitas Jaminan
            'nama_pemegang_hak'         => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'no_telp_pemegang_hak'      => ['type' => 'VARCHAR', 'constraint' => 25, 'null' => true],
            'no_sertifikat'             => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'tanggal_sertifikat'        => ['type' => 'DATE', 'null' => true],
            'jenis_dokumen'             => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'berlaku_sd'                => ['type' => 'DATE', 'null' => true],
            'hubungan_pemegang_hak'     => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'nama_jalan'                => ['type' => 'TEXT', 'null' => true],
            'kelurahan'                 => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'kecamatan'                 => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'kabupaten'                 => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'provinsi'                  => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            // Objek Jaminan
            'batas_utara'               => ['type' => 'TEXT', 'null' => true],
            'batas_timur'               => ['type' => 'TEXT', 'null' => true],
            'batas_selatan'             => ['type' => 'TEXT', 'null' => true],
            'batas_barat'               => ['type' => 'TEXT', 'null' => true],
            'lebar_jalan_masuk'         => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'lebar_jalan_lingkungan'    => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            // Taksasi (semua tersimpan untuk query ringan)
            'luas_tanah'                => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'nilai_indikasi_tanah'      => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'taksasi_tanah'             => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'luas_bangunan'             => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'nilai_indikasi_bangunan'   => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'taksasi_bangunan'          => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'total_nilai_taksasi'       => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'persen_likuidasi'          => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'maks_plafond'              => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'rasio_ltv'                 => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'created_at'                => ['type' => 'DATETIME', 'null' => true],
            'updated_at'                => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('agunan_id');
        $this->forge->createTable('detail_agunan_tanah');
    }

    public function down()
    {
        $this->forge->dropTable('detail_agunan_tanah');
    }
}
