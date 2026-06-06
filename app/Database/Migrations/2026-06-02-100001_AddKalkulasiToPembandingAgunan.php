<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddKalkulasiToPembandingAgunan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('pembanding_agunan', [
            'bentuk_tanah'            => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true, 'after' => 'jenis_sertifikat'],
            'lebar_depan'            => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 0],
            'lebar_jalan'            => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 0],
            'letak_tanah'            => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'kontur_tanah'           => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'harga_bangunan_baru_m2' => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'tahun_renovasi'         => ['type' => 'INT', 'constraint' => 4, 'null' => true],
            'discount'               => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'bobot'                  => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_lokasi'             => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_dokumen'            => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_luas_tanah'         => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_bentuk'             => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_frontage'           => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_jalan'              => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_posisi'             => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_fasilitas'          => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_lingkungan'         => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_kontur'             => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_cadangan1'          => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_cadangan2'          => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_cadangan3'          => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_cadangan4'          => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'nilai_indikasi_tanah_m2'=> ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('pembanding_agunan', [
            'bentuk_tanah', 'lebar_depan', 'lebar_jalan', 'letak_tanah', 'kontur_tanah',
            'harga_bangunan_baru_m2', 'tahun_renovasi', 'discount', 'bobot',
            'adj_lokasi', 'adj_dokumen', 'adj_luas_tanah', 'adj_bentuk', 'adj_frontage',
            'adj_jalan', 'adj_posisi', 'adj_fasilitas', 'adj_lingkungan', 'adj_kontur',
            'adj_cadangan1', 'adj_cadangan2', 'adj_cadangan3', 'adj_cadangan4',
            'nilai_indikasi_tanah_m2',
        ]);
    }
}
