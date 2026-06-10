<?php

namespace App\Models;

use CodeIgniter\Model;

class PembandingAgunanModel extends Model
{
    protected $table         = 'pembanding_agunan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'detail_agunan_id', 'urutan', 'alamat', 'jarak',
        'nama_yang_dihubungi', 'no_telepon', 'luas_tanah', 'luas_bangunan',
        'jenis_sertifikat', 'harga_penawaran',
        'bentuk_tanah', 'lebar_depan', 'lebar_jalan', 'letak_tanah', 'kontur_tanah',
        'kondisi_tanah', 'peruntukan',
        'harga_bangunan_baru_m2', 'tahun_renovasi', 'discount', 'bobot',
        'adj_lokasi', 'adj_dokumen', 'adj_luas_tanah', 'adj_bentuk', 'adj_frontage',
        'adj_jalan', 'adj_posisi', 'adj_fasilitas', 'adj_lingkungan', 'adj_kontur',
        'indikasi_nilai_properti', 'indikasi_pasar_bangunan_m2', 'indikasi_pasar_bangunan',
        'indikasi_nilai_tanah', 'indikasi_nilai_tanah_m2',
        'nilai_indikasi_tanah_m2',
        'foto_path',
    ];

    /** 10 faktor penyesuaian (kolom adj_*) sesuai ANALISA_AGUNAN.md §3.1 Tahap B (F51..F60). */
    public const ADJ_FIELDS = [
        'adj_lokasi', 'adj_dokumen', 'adj_luas_tanah', 'adj_bentuk', 'adj_frontage',
        'adj_jalan', 'adj_posisi', 'adj_fasilitas', 'adj_lingkungan', 'adj_kontur',
    ];

    /** Umur ekonomis bangunan pembanding (tahun) untuk penyusutan — Excel `F45` (40). */
    private const UMUR_EKONOMIS_PEMBANDING = 40;

    public function getByDetail(int $detailAgunanId): array
    {
        return $this->where('detail_agunan_id', $detailAgunanId)->orderBy('urutan', 'ASC')->findAll();
    }

    /**
     * Indikasi Nilai Tanah/m² satu pembanding — ANALISA_AGUNAN.md §3.1 Tahap A + B.
     *
     * F42 = harga_penawaran × (1 − discount)
     * F45 = (1 − (tahunPenilaian − tahun_renovasi)/40) × harga_bangunan_baru_m2
     * F46 = luas_bangunan × F45
     * F47 = F42 − F46
     * F48 = F47 ÷ luas_tanah
     * F65 = Σ adj_*
     * F66 = round(F48 × (1 + F65))
     *
     * @return array<string,mixed> field input + 'nilai_indikasi_tanah_m2' terhitung
     */
    public function hitungIndikasiM2(array $p, int $tahunPenilaian): array
    {
        $hargaPenawaran = (float) ($p['harga_penawaran'] ?? 0);
        $discount       = (float) ($p['discount'] ?? 0);
        $hargaBangM2    = (float) ($p['harga_bangunan_baru_m2'] ?? 0);
        $tahunRenovasi  = (int) ($p['tahun_renovasi'] ?? 0);
        $luasBangunan   = (float) ($p['luas_bangunan'] ?? 0);
        $luasTanah      = (float) ($p['luas_tanah'] ?? 0);

        $indikasiProperti = $hargaPenawaran * (1 - $discount);          // F42

        $nilaiBangunanM2 = 0.0;                                          // F45
        if ($tahunRenovasi > 0) {
            $nilaiBangunanM2 = (1 - ($tahunPenilaian - $tahunRenovasi) / self::UMUR_EKONOMIS_PEMBANDING) * $hargaBangM2;
        }
        $nilaiBangunan = $luasBangunan * $nilaiBangunanM2;               // F46
        $nilaiTanah    = $indikasiProperti - $nilaiBangunan;            // F47
        $nilaiTanahM2  = $luasTanah > 0 ? $nilaiTanah / $luasTanah : 0; // F48

        $totalAdj = 0.0;                                                 // F65
        foreach (self::ADJ_FIELDS as $field) {
            $totalAdj += (float) ($p[$field] ?? 0);
        }

        $nilaiIndikasi = (int) round($nilaiTanahM2 * (1 + $totalAdj));   // F66

        return array_merge($p, [
            'indikasi_nilai_properti'    => (int) round($indikasiProperti), // F42
            'indikasi_pasar_bangunan_m2' => (int) round($nilaiBangunanM2),  // F45
            'indikasi_pasar_bangunan'    => (int) round($nilaiBangunan),    // F46
            'indikasi_nilai_tanah'       => (int) round($nilaiTanah),       // F47
            'indikasi_nilai_tanah_m2'    => (int) round($nilaiTanahM2),     // F48
            'nilai_indikasi_tanah_m2'    => $nilaiIndikasi,                 // F66
        ]);
    }

    /**
     * Pembebanan pembanding — Excel sheet Tanah baris 68–74 (PEMBEBANAN).
     *
     * Bobot_i    = bobot manual tiap pembanding (E70/E71, pecahan 0–1; Σ harus = 100%)
     * marketVal  = Bobot_i × nilai_indikasi_tanah_m2_i (F66)          // F70/F71
     * tertimbang = Σ marketVal                                        // F73
     * hasil      = ROUNDDOWN(tertimbang, -5) = floor(/100000) × 100000 // F74
     *
     * @param array<int,array<string,mixed>> $pembandings
     * @return array{valid:bool, sum_bobot:float, nilai_indikasi_tanah:int}
     */
    public function hitungPembobotan(array $pembandings): array
    {
        $sumBobot   = 0.0;
        $tertimbang = 0.0;
        foreach ($pembandings as $p) {
            $bobot       = (float) ($p['bobot'] ?? 0);
            $sumBobot   += $bobot;
            $tertimbang += $bobot * (float) ($p['nilai_indikasi_tanah_m2'] ?? 0);
        }

        $nilai = $tertimbang > 0 ? (int) (floor($tertimbang / 100000) * 100000) : 0;

        return [
            'valid'                => $nilai > 0,
            'sum_bobot'            => $sumBobot,
            'nilai_indikasi_tanah' => $nilai,
        ];
    }
}
