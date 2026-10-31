<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Kolom tambahan untuk tab "Data Pembanding & Scoring" (referensi dari proyek kreda).
 * Bersifat aditif murni — tidak menyentuh kolom nilai_pasar/nilai_taksasi/maks_plafond/
 * rasio_ltv/status_agunan yang sudah ada (metodologi haircut/LTV lama tetap berjalan apa adanya).
 *
 * Prefix kriteria_ dan skor_ dipakai (bukan nama kolom polos seperti di kreda) karena tabel ini
 * sudah punya 'kondisi_body' dan 'catatan_survey' untuk metodologi survey/haircut yang berbeda.
 */
class AddScoringPembandingToDetailAgunanKendaraan extends Migration
{
    public function up()
    {
        $this->forge->addColumn('detail_agunan_kendaraan', [
            // 7 kriteria skoring + poin
            'kriteria_status_bpkb'       => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'status_agunan'],
            'skor_status_bpkb'           => ['type' => 'INT', 'constraint' => 2, 'default' => 0, 'after' => 'kriteria_status_bpkb'],
            'kriteria_jarak_tempuh'      => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'skor_status_bpkb'],
            'skor_jarak_tempuh'          => ['type' => 'INT', 'constraint' => 2, 'default' => 0, 'after' => 'kriteria_jarak_tempuh'],
            'kriteria_kondisi_body'      => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'skor_jarak_tempuh'],
            'skor_kondisi_body'          => ['type' => 'INT', 'constraint' => 2, 'default' => 0, 'after' => 'kriteria_kondisi_body'],
            'kriteria_service_kendaraan' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'skor_kondisi_body'],
            'skor_service_kendaraan'     => ['type' => 'INT', 'constraint' => 2, 'default' => 0, 'after' => 'kriteria_service_kendaraan'],
            'kriteria_umur_kendaraan'    => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'skor_service_kendaraan'],
            'skor_umur_kendaraan'        => ['type' => 'INT', 'constraint' => 2, 'default' => 0, 'after' => 'kriteria_umur_kendaraan'],
            'kriteria_asal_merek'        => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'skor_umur_kendaraan'],
            'skor_asal_merek'            => ['type' => 'INT', 'constraint' => 2, 'default' => 0, 'after' => 'kriteria_asal_merek'],
            'kriteria_marketability'     => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'skor_asal_merek'],
            'skor_marketability'         => ['type' => 'INT', 'constraint' => 2, 'default' => 0, 'after' => 'kriteria_marketability'],
            'total_skor'                 => ['type' => 'INT', 'constraint' => 3, 'default' => 0, 'after' => 'skor_marketability'],
            'persentase_skor'            => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0, 'after' => 'total_skor'],
            'kategori_skor'              => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'persentase_skor'],
            'catatan_survey_scoring'     => ['type' => 'TEXT', 'null' => true, 'after' => 'kategori_skor'],

            // Harga & valuasi CEV — referensi tambahan, tidak menggantikan nilai_taksasi
            'harga_kendaraan_objek'           => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0, 'after' => 'catatan_survey_scoring'],
            'total_nilai_indikasi_pasar_awal' => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0, 'after' => 'harga_kendaraan_objek'],
            'nilai_indikasi_pasar_kendaraan'  => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0, 'after' => 'total_nilai_indikasi_pasar_awal'],
            'cash_equivalent_factor'          => ['type' => 'DECIMAL', 'constraint' => '4,2', 'default' => 0.5, 'after' => 'nilai_indikasi_pasar_kendaraan'],
            'nilai_cev'                       => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0, 'after' => 'cash_equivalent_factor'],

            // Objek Penilaian — kolom ke-3 tabel Data Pembanding (mirror kriteria dinamis)
            'objek_umur_kendaraan'    => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'nilai_cev'],
            'objek_jarak_tempuh'      => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'objek_umur_kendaraan'],
            'objek_kondisi_body'      => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'objek_jarak_tempuh'],
            'objek_service_kendaraan' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'objek_kondisi_body'],
            'objek_sumber_informasi'  => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'objek_service_kendaraan'],
            'foto_objek_path'         => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true, 'after' => 'objek_sumber_informasi'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('detail_agunan_kendaraan', [
            'kriteria_status_bpkb', 'skor_status_bpkb',
            'kriteria_jarak_tempuh', 'skor_jarak_tempuh',
            'kriteria_kondisi_body', 'skor_kondisi_body',
            'kriteria_service_kendaraan', 'skor_service_kendaraan',
            'kriteria_umur_kendaraan', 'skor_umur_kendaraan',
            'kriteria_asal_merek', 'skor_asal_merek',
            'kriteria_marketability', 'skor_marketability',
            'total_skor', 'persentase_skor', 'kategori_skor', 'catatan_survey_scoring',
            'harga_kendaraan_objek', 'total_nilai_indikasi_pasar_awal',
            'nilai_indikasi_pasar_kendaraan', 'cash_equivalent_factor', 'nilai_cev',
            'objek_umur_kendaraan', 'objek_jarak_tempuh', 'objek_kondisi_body',
            'objek_service_kendaraan', 'objek_sumber_informasi', 'foto_objek_path',
        ]);
    }
}
