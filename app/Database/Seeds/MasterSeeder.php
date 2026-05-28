<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MasterSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $cabangs = [
            ['kode_cabang' => 'PST', 'nama_cabang' => 'Cabang Pusat',   'alamat' => 'Jl. Merdeka No. 1',     'is_active' => 1],
            ['kode_cabang' => 'JKT', 'nama_cabang' => 'Cabang Jakarta', 'alamat' => 'Jl. Sudirman No. 50',   'is_active' => 1],
            ['kode_cabang' => 'BDG', 'nama_cabang' => 'Cabang Bandung', 'alamat' => 'Jl. Asia Afrika No. 12','is_active' => 1],
        ];
        $this->upsertBy('s_master_cabang', 'kode_cabang', $cabangs, $now);

        $jenisUsaha = [
            ['nama' => 'Perdagangan', 'deskripsi' => 'Usaha jual beli barang', 'is_active' => 1],
            ['nama' => 'Jasa',        'deskripsi' => 'Usaha penyedia jasa',     'is_active' => 1],
            ['nama' => 'Manufaktur',  'deskripsi' => 'Usaha produksi barang',   'is_active' => 1],
            ['nama' => 'Pertanian',   'deskripsi' => 'Usaha agrikultur',         'is_active' => 1],
        ];
        $this->upsertBy('s_master_jenis_usaha', 'nama', $jenisUsaha, $now);

        $jenisAgunan = [
            ['nama' => 'Tanah Kosong',     'deskripsi' => 'Tanah belum ada bangunan', 'is_active' => 1],
            ['nama' => 'Tanah & Bangunan', 'deskripsi' => 'Tanah dengan bangunan',    'is_active' => 1],
            ['nama' => 'Kios',             'deskripsi' => 'Kios/lapak',               'is_active' => 1],
            ['nama' => 'Ruko',             'deskripsi' => 'Rumah toko',               'is_active' => 1],
            ['nama' => 'Kendaraan',        'deskripsi' => 'BPKB kendaraan bermotor',  'is_active' => 1],
            ['nama' => 'Deposito',         'deskripsi' => 'Bilyet Deposito',          'is_active' => 1],
            ['nama' => 'Tabungan',         'deskripsi' => 'Saldo Tabungan',           'is_active' => 1],
        ];
        $this->upsertBy('s_master_jenis_agunan', 'nama', $jenisAgunan, $now);

        $produk = [
            ['kode' => 'KMU', 'nama' => 'Kredit Modal Usaha', 'bunga_default_tahun' => 14.00, 'tenor_max_bulan' => 36, 'plafond_max' => 500000000,  'is_active' => 1],
            ['kode' => 'KIV', 'nama' => 'Kredit Investasi',    'bunga_default_tahun' => 12.50, 'tenor_max_bulan' => 60, 'plafond_max' => 2000000000, 'is_active' => 1],
            ['kode' => 'KMK', 'nama' => 'Kredit Modal Kerja',  'bunga_default_tahun' => 13.00, 'tenor_max_bulan' => 24, 'plafond_max' => 1000000000, 'is_active' => 1],
        ];
        $this->upsertBy('s_master_produk_kredit', 'kode', $produk, $now);

        $params = [
            ['param_key' => 'idir_max',          'param_value' => '60',  'param_type' => 'percent', 'keterangan' => 'Batas maksimum IDIR (%)'],
            ['param_key' => 'rpc_min_ratio',     'param_value' => '1.5', 'param_type' => 'number',  'keterangan' => 'Minimum rasio RPC ÷ Total Angsuran'],
            ['param_key' => 'rpc_percent_laba',  'param_value' => '75',  'param_type' => 'percent', 'keterangan' => 'Persentase Laba Bersih untuk hitung RPC'],
            ['param_key' => 'ltv_max',           'param_value' => '80',  'param_type' => 'percent', 'keterangan' => 'Batas maksimum LTV (%)'],
            ['param_key' => 'sla_sales_hari',    'param_value' => '1',   'param_type' => 'number',  'keterangan' => 'SLA Sales (hari kerja)'],
            ['param_key' => 'sla_analis_hari',   'param_value' => '3',   'param_type' => 'number',  'keterangan' => 'SLA Analis (hari kerja)'],
            ['param_key' => 'sla_pimpinan_hari', 'param_value' => '1',   'param_type' => 'number',  'keterangan' => 'SLA Pimpinan (hari kerja)'],
        ];
        $this->upsertBy('s_parameter_sistem', 'param_key', $params, $now);
    }

    private function upsertBy(string $table, string $uniqueKey, array $rows, string $now): void
    {
        foreach ($rows as $row) {
            $exists = $this->db->table($table)
                ->where($uniqueKey, $row[$uniqueKey])
                ->countAllResults() > 0;

            if ($exists) {
                $update = $row;
                unset($update[$uniqueKey]);
                $update['updated_at'] = $now;
                $this->db->table($table)
                    ->where($uniqueKey, $row[$uniqueKey])
                    ->update($update);
            } else {
                $row['created_at'] = $now;
                $row['updated_at'] = $now;
                $this->db->table($table)->insert($row);
            }
        }
    }
}
