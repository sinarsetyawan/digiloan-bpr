<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAnalisaKeuanganTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'pengajuan_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'analis_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            // Input Laba Rugi
            'pendapatan_usaha'      => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'pendapatan_lainnya'    => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'hpp_pembelian'         => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'biaya_ops_produk'      => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'sewa_kontrak'          => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'gaji_pegawai'          => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'telepon_listrik'       => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'transportasi'          => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'pengeluaran_lainnya'   => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'biaya_promosi'         => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'komisi_penjualan'      => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            // Input Rasio
            'biaya_rumah_tangga'    => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'angsuran_berjalan'     => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'angsuran_baru'         => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            // Kalkulasi tersimpan (query ringan, MAK tinggal SELECT 1 baris)
            'total_pendapatan'      => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'hpp'                   => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'laba_kotor'            => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'total_biaya_ops'       => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'total_beban_pemasaran' => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'laba_bersih'           => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'disposable_income'     => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'rpc'                   => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'idir'                  => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'created_at'            => ['type' => 'DATETIME', 'null' => true],
            'updated_at'            => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('pengajuan_id');
        $this->forge->createTable('analisa_keuangan');
    }

    public function down()
    {
        $this->forge->dropTable('analisa_keuangan');
    }
}
