<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDetailAgunanKendaraanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'agunan_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            // Identitas kendaraan
            'jenis'               => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],  // Mobil / Motor
            'merk'                => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'tipe'                => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'varian'              => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'tahun_pembuatan'     => ['type' => 'INT', 'constraint' => 4, 'null' => true],
            'warna'               => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'no_polisi'           => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'no_rangka'           => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'no_mesin'            => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'transmisi'           => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'bahan_bakar'         => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'kilometer'           => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            // Eligibility usia (§3a)
            'tahun_jatuh_tempo'   => ['type' => 'INT', 'constraint' => 4, 'null' => true],
            'usia_jatuh_tempo'    => ['type' => 'INT', 'constraint' => 4, 'default' => 0],
            'eligible'            => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            // Kepemilikan
            'nama_pemilik_bpkb'   => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'nik_pemilik'         => ['type' => 'VARCHAR', 'constraint' => 25, 'null' => true],
            'hubungan_debitur'    => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'alamat_pemilik'      => ['type' => 'TEXT', 'null' => true],
            // Survey
            'kondisi_body'        => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'kondisi_mesin'       => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'kondisi_ban'         => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'kondisi_interior'    => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'kondisi_dokumen'     => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'catatan_survey'      => ['type' => 'TEXT', 'null' => true],
            // Verifikasi legal (knockout)
            'status_leasing'      => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'status_blokir'       => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'cek_fisik_rangka'    => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'cek_fisik_mesin'     => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'keaslian_bpkb'       => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'nama_sesuai_debitur' => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
            'status_legal'        => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            // Harga & penyesuaian (§7, §8)
            'sumber_harga'        => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'harga_referensi'     => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'adj_body'            => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_mesin'           => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_ban'             => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'adj_dokumen'         => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            'total_penyesuaian'   => ['type' => 'DECIMAL', 'constraint' => '5,4', 'default' => 0],
            // Nilai (§9) — semua tersimpan untuk query ringan
            'nilai_pasar'         => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'haircut'             => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'persen_likuidasi'    => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'nilai_likuidasi'     => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'nilai_taksasi'       => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'maks_plafond'        => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'rasio_ltv'           => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0],
            'status_agunan'       => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            // Legal / covenant (§10)
            'no_sertifikat_fidusia' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'tgl_fidusia'         => ['type' => 'DATE', 'null' => true],
            'polis_asuransi'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'jenis_asuransi'      => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'tgl_akhir_polis'     => ['type' => 'DATE', 'null' => true],
            // Penilai
            'nama_penilai'        => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'tanggal_survey'      => ['type' => 'DATE', 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('agunan_id');
        $this->forge->createTable('detail_agunan_kendaraan');
    }

    public function down()
    {
        $this->forge->dropTable('detail_agunan_kendaraan');
    }
}
