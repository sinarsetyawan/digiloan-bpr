<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailAgunanKendaraanModel extends Model
{
    protected $table         = 'detail_agunan_kendaraan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'agunan_id',
        'jenis', 'merk', 'tipe', 'varian', 'tahun_pembuatan', 'warna',
        'no_polisi', 'no_rangka', 'no_mesin', 'transmisi', 'bahan_bakar', 'kilometer',
        'tahun_jatuh_tempo', 'usia_jatuh_tempo', 'eligible',
        'nama_pemilik_bpkb', 'nik_pemilik', 'hubungan_debitur', 'alamat_pemilik',
        'kondisi_body', 'kondisi_mesin', 'kondisi_ban', 'kondisi_interior', 'kondisi_dokumen', 'catatan_survey',
        'status_leasing', 'status_blokir', 'cek_fisik_rangka', 'cek_fisik_mesin', 'keaslian_bpkb',
        'nama_sesuai_debitur', 'status_legal',
        'sumber_harga', 'harga_referensi',
        'adj_body', 'adj_mesin', 'adj_ban', 'adj_dokumen', 'total_penyesuaian',
        'nilai_pasar', 'haircut', 'persen_likuidasi', 'nilai_likuidasi', 'nilai_taksasi',
        'maks_plafond', 'rasio_ltv', 'status_agunan',
        'no_sertifikat_fidusia', 'tgl_fidusia', 'polis_asuransi', 'jenis_asuransi', 'tgl_akhir_polis',
        'nama_penilai', 'tanggal_survey',
    ];

    /**
     * Peta penyesuaian kondisi → fraksi (§8 AGUNAN_KENDARAAN.md).
     * Dipakai server-side agar nilai adj tidak bisa dimanipulasi dari form.
     */
    public const ADJ_MAP = [
        'body' => [
            'Sangat Baik' => 0.03, 'Baik' => 0.0, 'Cukup' => -0.05, 'Kurang' => -0.10, 'Rusak Berat' => -0.20,
        ],
        'mesin' => [
            'Sangat Baik' => 0.02, 'Baik' => 0.0, 'Cukup' => -0.05, 'Kurang' => -0.10, 'Rusak Berat' => -0.20,
        ],
        'ban' => [
            'Baru' => 0.01, 'Baik' => 0.0, 'Cukup' => -0.02, 'Tipis' => -0.05, 'Harus Diganti' => -0.10,
        ],
        'dokumen' => [
            'Lengkap' => 0.0, 'Pajak Mati < 1 Tahun' => -0.02, 'Pajak Mati > 1 Tahun' => -0.05,
            'STNK Bermasalah' => -0.10, 'BPKB Bermasalah' => null, // null = knockout (Tidak Layak)
        ],
    ];

    public function findByAgunan(int $agunanId): ?array
    {
        return $this->where('agunan_id', $agunanId)->first();
    }

    /**
     * Penyesuaian kondisi → fraksi. Mengembalikan adj per kelompok + total.
     * dokumen 'BPKB Bermasalah' menjadikan total non-layak (ditandai dokumen_knockout).
     */
    public function hitungPenyesuaian(array $input): array
    {
        $clamp = static fn ($v): float => max(-9.9999, min(9.9999, (float) $v));

        $adj = [];
        $dokKnockout = false;
        foreach (['body', 'mesin', 'ban', 'dokumen'] as $grp) {
            $kondisi = (string) ($input['kondisi_' . $grp] ?? '');
            $val     = self::ADJ_MAP[$grp][$kondisi] ?? 0.0;
            if ($val === null) { // BPKB Bermasalah
                $dokKnockout = true;
                $val = 0.0;
            }
            $adj['adj_' . $grp] = $clamp($val);
        }
        $adj['total_penyesuaian'] = $clamp($adj['adj_body'] + $adj['adj_mesin'] + $adj['adj_ban'] + $adj['adj_dokumen']);
        $adj['dokumen_knockout']  = $dokKnockout;

        return $adj;
    }

    /**
     * Engine taksasi kendaraan (§9). Mengikuti pola DetailAgunanTanahModel::kalkulasiTaksasi():
     * Nilai Pasar Wajar → persen_likuidasi → Nilai Taksasi & Maks Plafond → LTV.
     */
    public function kalkulasiTaksasi(array $input, int $plafondDiajukan): array
    {
        $hargaReferensi = (int) ($input['harga_referensi'] ?? 0);
        $totalAdj       = (float) ($input['total_penyesuaian'] ?? 0); // fraksi
        $haircut        = (float) ($input['haircut'] ?? 0);           // persen

        $persenLikuidasi = max(0.0, min(100.0, 100.0 - $haircut));
        $nilaiPasar      = (int) round($hargaReferensi * (1 + $totalAdj));
        $nilaiLikuidasi  = (int) round($nilaiPasar * $persenLikuidasi / 100);
        $nilaiTaksasi    = $nilaiPasar;                 // = Nilai Pasar Wajar (§9)
        $maksPlafond     = $nilaiLikuidasi;             // persen_likuidasi × nilai_taksasi

        $rasioLtv = 0.0;
        if ($nilaiTaksasi > 0 && $plafondDiajukan > 0) {
            $rasioLtv = min(round(($plafondDiajukan / $nilaiTaksasi) * 100, 2), 9999999.99);
        }

        return [
            'persen_likuidasi' => round($persenLikuidasi, 2),
            'nilai_pasar'      => $nilaiPasar,
            'nilai_likuidasi'  => $nilaiLikuidasi,
            'nilai_taksasi'    => $nilaiTaksasi,
            'maks_plafond'     => $maksPlafond,
            'rasio_ltv'        => $rasioLtv,
        ];
    }

    /**
     * Eligibility usia (§3a). Usia dihitung pada saat jatuh tempo.
     * @return array{usia:int, eligible:bool}
     */
    public function cekEligibilitas(string $jenis, int $tahunPembuatan, int $tahunJatuhTempo, int $usiaMaxMobil, int $usiaMaxMotor): array
    {
        if ($tahunPembuatan <= 0 || $tahunJatuhTempo <= 0) {
            return ['usia' => 0, 'eligible' => false];
        }
        $usia  = $tahunJatuhTempo - $tahunPembuatan;
        $batas = (strtolower($jenis) === 'motor') ? $usiaMaxMotor : $usiaMaxMobil;

        return ['usia' => $usia, 'eligible' => ($usia >= 0 && $usia <= $batas)];
    }

    /**
     * Status legal (§6 verifikasi, §11). 'BEBAS' bila lolos seluruh knockout, selain itu 'TIDAK LAYAK'.
     */
    public function cekStatusLegal(array $input): string
    {
        $leasing = (string) ($input['status_leasing'] ?? '');
        $blokir  = (string) ($input['status_blokir'] ?? '');
        $rangka  = (string) ($input['cek_fisik_rangka'] ?? '');
        $mesin   = (string) ($input['cek_fisik_mesin'] ?? '');
        $bpkb    = (string) ($input['keaslian_bpkb'] ?? '');
        $nama    = (string) ($input['nama_sesuai_debitur'] ?? '');

        $knockout =
            ($leasing !== '' && stripos($leasing, 'Bebas') === false)
            || ($blokir !== '' && stripos($blokir, 'Tidak') === false)
            || ($rangka !== '' && stripos($rangka, 'Sesuai') === false)
            || ($mesin !== '' && stripos($mesin, 'Sesuai') === false)
            || ($bpkb !== '' && stripos($bpkb, 'Asli') === false)
            || (stripos($nama, 'tidak lengkap') !== false);

        return $knockout ? 'TIDAK LAYAK' : 'BEBAS';
    }

    /**
     * Status agunan akhir (§11). LAYAK bila seluruh syarat terpenuhi.
     */
    public function tentukanStatusAgunan(array $ctx): string
    {
        $eligible    = (bool) ($ctx['eligible'] ?? false);
        $statusLegal = (string) ($ctx['status_legal'] ?? '');
        $totalAdj    = (float) ($ctx['total_penyesuaian'] ?? 0);
        $dokKnockout = (bool) ($ctx['dokumen_knockout'] ?? false);
        $nilaiTaksasi = (int) ($ctx['nilai_taksasi'] ?? 0);
        $maksPlafond = (int) ($ctx['maks_plafond'] ?? 0);
        $plafond     = (int) ($ctx['plafond'] ?? 0);
        $ltv         = (float) ($ctx['rasio_ltv'] ?? 0);
        $ltvMax      = (float) ($ctx['ltv_max'] ?? 80);

        $layak = $eligible
            && $statusLegal === 'BEBAS'
            && ! $dokKnockout
            && $totalAdj >= -0.40
            && $nilaiTaksasi > 0
            && ($plafond <= 0 || $plafond <= $maksPlafond)
            && ($plafond <= 0 || $ltv <= $ltvMax);

        return $layak ? 'LAYAK' : 'TIDAK LAYAK';
    }
}
