<?php

namespace App\Models;

use CodeIgniter\Model;

class AnalisaKeuanganModel extends Model
{
    protected $table         = 'analisa_keuangan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'pengajuan_id', 'analis_id',
        'pendapatan_usaha', 'pendapatan_lainnya',
        'hpp_pembelian', 'biaya_ops_produk',
        'sewa_kontrak', 'gaji_pegawai', 'telepon_listrik', 'transportasi', 'pengeluaran_lainnya',
        'biaya_promosi', 'komisi_penjualan',
        'biaya_rumah_tangga', 'angsuran_berjalan', 'angsuran_baru',
        'total_pendapatan', 'hpp', 'laba_kotor',
        'total_biaya_ops', 'total_beban_pemasaran', 'laba_bersih',
        'disposable_income', 'rpc', 'ratio_rpc', 'idir',
    ];

    public function findByPengajuan(int $pengajuanId): ?array
    {
        return $this->where('pengajuan_id', $pengajuanId)->first();
    }

    public function kalkulasi(array $input): array
    {
        $d = function (string $key) use ($input): int {
            return (int) ($input[$key] ?? 0);
        };

        $total_pendapatan      = $d('pendapatan_usaha') + $d('pendapatan_lainnya');
        $hpp                   = $d('hpp_pembelian') + $d('biaya_ops_produk');
        $laba_kotor            = $total_pendapatan - $hpp;
        $total_biaya_ops       = $d('sewa_kontrak') + $d('gaji_pegawai') + $d('telepon_listrik') + $d('transportasi') + $d('pengeluaran_lainnya');
        $total_beban_pemasaran = $d('biaya_promosi') + $d('komisi_penjualan');
        $laba_bersih           = $laba_kotor - $total_biaya_ops - $total_beban_pemasaran;
        $disposable_income     = $laba_bersih - $d('biaya_rumah_tangga');
        $rpc                   = (int) round($laba_bersih * 0.75);

        $total_angsuran = $d('angsuran_berjalan') + $d('angsuran_baru');
        $idir = $disposable_income > 0
            ? round(($total_angsuran / $disposable_income) * 100, 2)
            : 0;
        $ratio_rpc = $total_angsuran > 0
            ? round($rpc / $total_angsuran, 2)
            : 0;

        return array_merge($input, [
            'total_pendapatan'      => $total_pendapatan,
            'hpp'                   => $hpp,
            'laba_kotor'            => $laba_kotor,
            'total_biaya_ops'       => $total_biaya_ops,
            'total_beban_pemasaran' => $total_beban_pemasaran,
            'laba_bersih'           => $laba_bersih,
            'disposable_income'     => $disposable_income,
            'rpc'                   => $rpc,
            'ratio_rpc'             => $ratio_rpc,
            'idir'                  => $idir,
        ]);
    }
}
