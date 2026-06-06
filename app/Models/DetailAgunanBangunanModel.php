<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailAgunanBangunanModel extends Model
{
    protected $table         = 'detail_agunan_bangunan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'agunan_id',
        'konstruksi', 'lantai', 'dinding', 'partisi', 'langit_langit',
        'pintu', 'jendela', 'atap', 'pengecatan',
        'luas_lt1', 'luas_lt2', 'luas_lt3', 'luas_total',
        'biaya_baru_m2', 'rcn', 'umur_ekonomis', 'tahun_dibangun', 'tahun_renovasi',
        'persen_pemeliharaan', 'nilai_sisa_lama', 'nilai_sisa_baru',
        'persen_luas_lama', 'persen_luas_renovasi', 'persen_penyusutan',
        'nilai_pasar_bangunan', 'nilai_pasar_bangunan_m2',
    ];

    public function findByAgunan(int $agunanId): ?array
    {
        return $this->where('agunan_id', $agunanId)->first();
    }

    /**
     * Cost Approach bangunan — ANALISA_AGUNAN.md §3.2.
     *
     * luas_total        = luas_lt1 + luas_lt2 + luas_lt3                                 // D10
     * rcn               = biaya_baru_m2 × luas_total                                     // J41
     * nilai_sisa_lama   = (1 − (tahunPenilaian − tahun_dibangun)/umur) + pemeliharaan    // N29
     * nilai_sisa_baru   = (1 − (tahun_renovasi − tahun_dibangun)/umur) + pemeliharaan    // N36
     *                     (porsi renovasi dianggap lebih muda: usia efektif = renovasi − dibangun)
     * persen_penyusutan = 1 − ((nilai_sisa_lama×persen_luas_lama)+(persen_luas_renovasi×nilai_sisa_baru)) // N42
     * nilai_pasar       = round(rcn × (1 − persen_penyusutan))                           // J53
     * nilai_pasar_m2    = round(nilai_pasar ÷ luas_total)                                // J54
     *
     * @return array<string,mixed> field input + nilai terhitung
     */
    public function kalkulasiCostApproach(array $in, int $tahunPenilaian): array
    {
        $luasTotal = (float) ($in['luas_lt1'] ?? 0) + (float) ($in['luas_lt2'] ?? 0) + (float) ($in['luas_lt3'] ?? 0);
        $biayaM2   = (float) ($in['biaya_baru_m2'] ?? 0);
        $umur      = (float) ($in['umur_ekonomis'] ?? 0);
        $pemel     = (float) ($in['persen_pemeliharaan'] ?? 0);
        $thnDibangun = (int) ($in['tahun_dibangun'] ?? 0);
        $thnRenovasi = (int) ($in['tahun_renovasi'] ?? 0);
        $porsiLama   = (float) ($in['persen_luas_lama'] ?? 0);
        $porsiReno   = (float) ($in['persen_luas_renovasi'] ?? 0);

        $rcn = (int) round($biayaM2 * $luasTotal);                       // J41

        $nilaiSisaLama = 0.0;                                            // N29
        if ($umur > 0 && $thnDibangun > 0) {
            $nilaiSisaLama = (1 - ($tahunPenilaian - $thnDibangun) / $umur) + $pemel;
        }
        $nilaiSisaBaru = 0.0;                                            // N36
        if ($umur > 0 && $thnRenovasi > 0 && $thnDibangun > 0) {
            $nilaiSisaBaru = (1 - ($thnRenovasi - $thnDibangun) / $umur) + $pemel;
        }

        // N42 — penyusutan tertimbang; bila tak ada porsi renovasi pakai porsi lama saja.
        $persenPenyusutan = 1 - (($nilaiSisaLama * $porsiLama) + ($porsiReno * $nilaiSisaBaru));

        $nilaiPasar   = (int) round($rcn * (1 - $persenPenyusutan));     // J53 (faktor lain-lain = 0)
        $nilaiPasarM2 = $luasTotal > 0 ? (int) round($nilaiPasar / $luasTotal) : 0; // J54

        return array_merge($in, [
            'luas_total'              => $luasTotal,
            'rcn'                     => $rcn,
            'nilai_sisa_lama'         => round($nilaiSisaLama, 4),
            'nilai_sisa_baru'         => round($nilaiSisaBaru, 4),
            'persen_penyusutan'       => round($persenPenyusutan, 4),
            'nilai_pasar_bangunan'    => $nilaiPasar,
            'nilai_pasar_bangunan_m2' => $nilaiPasarM2,
        ]);
    }
}
