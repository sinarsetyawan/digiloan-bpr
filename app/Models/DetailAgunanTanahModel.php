<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailAgunanTanahModel extends Model
{
    protected $table         = 'detail_agunan_tanah';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'agunan_id', 'nama_penilai', 'tanggal_survey', 'tanggal_pemeriksaan',
        'nama_pemegang_hak', 'no_telp_pemegang_hak', 'no_sertifikat',
        'tanggal_sertifikat', 'jenis_dokumen', 'berlaku_sd', 'hubungan_pemegang_hak',
        'nama_jalan', 'kelurahan', 'kecamatan', 'kabupaten', 'provinsi',
        'batas_utara', 'batas_timur', 'batas_selatan', 'batas_barat',
        'lebar_jalan_masuk', 'lebar_jalan_lingkungan',
        'luas_tanah', 'nilai_indikasi_tanah', 'taksasi_tanah',
        'luas_bangunan', 'nilai_indikasi_bangunan', 'taksasi_bangunan',
        'total_nilai_taksasi', 'persen_likuidasi', 'maks_plafond', 'rasio_ltv',
    ];

    public function findByAgunan(int $agunanId): ?array
    {
        return $this->where('agunan_id', $agunanId)->first();
    }

    public function kalkulasiTaksasi(array $input, int $plafondDiajukan): array
    {
        $luasTanah           = (float) ($input['luas_tanah'] ?? 0);
        $nilaiTanah          = (int) ($input['nilai_indikasi_tanah'] ?? 0);
        $luasBangunan        = (float) ($input['luas_bangunan'] ?? 0);
        $nilaiBangunan       = (int) ($input['nilai_indikasi_bangunan'] ?? 0);
        $persenLikuidasi     = (float) ($input['persen_likuidasi'] ?? 0);

        $taksasiTanah        = (int) ($luasTanah * $nilaiTanah);
        $taksasiBangunan     = (int) ($luasBangunan * $nilaiBangunan);
        $totalTaksasi        = $taksasiTanah + $taksasiBangunan;
        $maksPlafond         = (int) ($totalTaksasi * $persenLikuidasi / 100);
        // Hindari divide-by-zero; cap di 9999999.99 (max DECIMAL 10,2)
        $rasioLtv = 0;
        if ($totalTaksasi > 0 && $plafondDiajukan > 0) {
            $rasioLtv = min(round(($plafondDiajukan / $totalTaksasi) * 100, 2), 9999999.99);
        }

        return array_merge($input, [
            'taksasi_tanah'       => $taksasiTanah,
            'taksasi_bangunan'    => $taksasiBangunan,
            'total_nilai_taksasi' => $totalTaksasi,
            'maks_plafond'        => $maksPlafond,
            'rasio_ltv'           => $rasioLtv,
        ]);
    }
}
