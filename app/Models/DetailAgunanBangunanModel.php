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
        'biaya_standar_m2', 'harga_satuan_lt1', 'harga_satuan_lt2', 'harga_satuan_lt3', 'volume_total',
        'biaya_baru_m2', 'rcn', 'umur_ekonomis', 'tahun_dibangun',
        'persen_pemeliharaan', 'persen_lain', 'persen_penyusutan',
        'nilai_pasar_bangunan', 'nilai_pasar_bangunan_m2', 'nilai_pasar_bangunan_m2_bulat',
    ];

    public function findByAgunan(int $agunanId): ?array
    {
        return $this->where('agunan_id', $agunanId)->first();
    }

    /**
     * Cost Approach bangunan — mengikuti sheet "Bangunan" (new agunan.xlsx).
     *
     * Per lantai:
     *   volume_n   = (harga_satuan_n > 0) ? luas_lt_n : 0                                // G16..G18
     *   jumlah_n   = harga_satuan_n × volume_n                                           // J16..J18
     * volume_total = Σ volume_n                                                          // G19
     * grand_total  = Σ jumlah_n  (blok Penyesuaian/J25 diabaikan = 0)                    // J19/J27
     * biaya_baru_m2 (J30) = round(grand_total ÷ volume_total)                            // J29→J30
     * rcn          = biaya_baru_m2 × volume_total                                        // J31
     * umur_persen  = (tahunPenilaian − tahun_dibangun) ÷ umur_ekonomis                   // F37
     * persen_penyusutan = umur_persen − persen_pemeliharaan                              // F39
     * nilai_pasar  = round(rcn × (1 − persen_penyusutan) × (1 − persen_lain))           // J42
     * nilai_pasar_m2    = round(nilai_pasar ÷ volume_total)                             // J43
     * nilai_pasar_m2_bulat = rounddown(nilai_pasar_m2 ; −5)  → kelipatan 100.000        // J44
     *
     * Catatan: biaya_standar_m2 (J12) hanya referensi, tidak dipakai perhitungan.
     *          luas_total tetap = Σ luas (display saja).
     *
     * @return array<string,mixed> field input + nilai terhitung
     */
    public function kalkulasiCostApproach(array $in, int $tahunPenilaian): array
    {
        $umur        = (float) ($in['umur_ekonomis'] ?? 0);
        $pemel       = (float) ($in['persen_pemeliharaan'] ?? 0);
        $lain        = (float) ($in['persen_lain'] ?? 0);
        $thnDibangun = (int) ($in['tahun_dibangun'] ?? 0);

        $luasTotal   = 0.0;   // D10 — Σ luas (display)
        $volumeTotal = 0.0;   // G19 — Σ volume lantai ber-harga
        $grandTotal  = 0.0;   // J19 — Σ jumlah harga lantai
        for ($i = 1; $i <= 3; $i++) {
            $luas        = (float) ($in["luas_lt{$i}"] ?? 0);
            $hargaSatuan = (float) ($in["harga_satuan_lt{$i}"] ?? 0);
            $volume      = $hargaSatuan > 0 ? $luas : 0.0;              // G16..G18

            $luasTotal   += $luas;
            $volumeTotal += $volume;
            $grandTotal  += $hargaSatuan * $volume;                     // J16..J18
        }

        $biayaM2 = $volumeTotal > 0 ? (int) round($grandTotal / $volumeTotal) : 0;       // J30
        $rcn     = (int) round($biayaM2 * $volumeTotal);                                 // J31

        $umurPersen = 0.0;                                               // F37
        if ($umur > 0 && $thnDibangun > 0) {
            $umurPersen = ($tahunPenilaian - $thnDibangun) / $umur;
        }
        $persenPenyusutan = $umurPersen - $pemel;                        // F39

        $nilaiPasar       = (int) round($rcn * (1 - $persenPenyusutan) * (1 - $lain));     // J42
        $nilaiPasarM2     = $volumeTotal > 0 ? (int) round($nilaiPasar / $volumeTotal) : 0; // J43
        $nilaiPasarM2Bulat = $nilaiPasarM2 > 0 ? (int) (floor($nilaiPasarM2 / 100000) * 100000) : 0; // J44

        return array_merge($in, [
            'luas_total'                    => $luasTotal,
            'volume_total'                  => $volumeTotal,
            'biaya_baru_m2'                 => $biayaM2,
            'rcn'                           => $rcn,
            'persen_penyusutan'             => round($persenPenyusutan, 4),
            'nilai_pasar_bangunan'          => $nilaiPasar,
            'nilai_pasar_bangunan_m2'       => $nilaiPasarM2,
            'nilai_pasar_bangunan_m2_bulat' => $nilaiPasarM2Bulat,
        ]);
    }
}
