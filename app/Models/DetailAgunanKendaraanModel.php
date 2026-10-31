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
        // ── Data Pembanding & Scoring (referensi proyek kreda, tambahan — lihat catatan di bawah) ──
        'kriteria_status_bpkb', 'skor_status_bpkb',
        'kriteria_jarak_tempuh', 'skor_jarak_tempuh',
        'kriteria_kondisi_body', 'skor_kondisi_body',
        'kriteria_service_kendaraan', 'skor_service_kendaraan',
        'kriteria_umur_kendaraan', 'skor_umur_kendaraan',
        'kriteria_asal_merek', 'skor_asal_merek',
        'kriteria_marketability', 'skor_marketability',
        'total_skor', 'persentase_skor', 'kategori_skor', 'catatan_survey_scoring',
        'harga_kendaraan_objek', 'total_nilai_indikasi_pasar_awal', 'nilai_indikasi_pasar_kendaraan',
        'cash_equivalent_factor', 'nilai_cev',
        'objek_umur_kendaraan', 'objek_jarak_tempuh', 'objek_kondisi_body',
        'objek_service_kendaraan', 'objek_sumber_informasi', 'foto_objek_path',
    ];

    /**
     * Peta skor 7 kriteria Data Pembanding & Scoring (referensi kreda, "Kertas Kerja Penilaian
     * Agunan Kendaraan Bekas.xlsx" sheet "Parameter"). BERSIFAT TAMBAHAN — tidak dipakai oleh
     * metodologi haircut/LTV lama (ADJ_MAP di atas). Field diberi prefix 'kriteria_' karena
     * 'kondisi_body'/'catatan_survey' sudah dipakai kolom metodologi lama pada tabel yang sama.
     * Dipakai server-side agar skor tidak bisa dimanipulasi dari form.
     */
    public const SCORE_MAP = [
        'kriteria_status_bpkb' => [
            'Asli dan sesuai dengan kendaraan/debitur' => ['skor' => 2, 'kategori' => 'Baik'],
            'Asli tetapi terdapat catatan/perbedaan administratif yang masih dapat diterima' => ['skor' => 1, 'kategori' => 'Cukup'],
            'Tidak asli / tidak sesuai / bermasalah' => ['skor' => 0, 'kategori' => 'Kurang'],
        ],
        'kriteria_jarak_tempuh' => [
            '≤ 50.000 km' => ['skor' => 2, 'kategori' => 'Baik'],
            '> 50.000 – 100.000 km' => ['skor' => 1, 'kategori' => 'Cukup'],
            '> 100.000 km' => ['skor' => 0, 'kategori' => 'Kurang'],
        ],
        'kriteria_kondisi_body' => [
            'Mulus, terawat, tidak ada kerusakan berarti' => ['skor' => 2, 'kategori' => 'Baik'],
            'Cukup terawat, terdapat beberapa lecet/penyok ringan' => ['skor' => 1, 'kategori' => 'Cukup'],
            'Banyak kerusakan / kondisi kurang terawat' => ['skor' => 0, 'kategori' => 'Kurang'],
        ],
        'kriteria_service_kendaraan' => [
            'Teratur sesuai standar dan terdokumentasi' => ['skor' => 2, 'kategori' => 'Baik'],
            'Pernah melakukan service tetapi tidak teratur' => ['skor' => 1, 'kategori' => 'Cukup'],
            'Tidak pernah/tidak diketahui riwayat service' => ['skor' => 0, 'kategori' => 'Kurang'],
        ],
        'kriteria_umur_kendaraan' => [
            '≤ 2 tahun' => ['skor' => 3, 'kategori' => 'Sangat Baik'],
            '> 2 – 5 tahun' => ['skor' => 2, 'kategori' => 'Baik'],
            '> 5 – 8 tahun' => ['skor' => 1, 'kategori' => 'Cukup'],
            '> 8 tahun' => ['skor' => 0, 'kategori' => 'Kurang'],
        ],
        'kriteria_asal_merek' => [
            'Merek Jepang dengan jaringan purna jual luas' => ['skor' => 2, 'kategori' => 'Baik'],
            'Merek non-Jepang dengan jaringan purna jual cukup luas' => ['skor' => 1, 'kategori' => 'Cukup'],
            'Merek dengan jaringan purna jual terbatas' => ['skor' => 0, 'kategori' => 'Kurang'],
        ],
        'kriteria_marketability' => [
            'Sangat diminati pasar, mudah dijual kembali' => ['skor' => 3, 'kategori' => 'Sangat Baik'],
            'Cukup diminati dan relatif mudah dijual kembali' => ['skor' => 2, 'kategori' => 'Baik'],
            'Permintaan pasar terbatas' => ['skor' => 1, 'kategori' => 'Cukup'],
            'Sulit dijual kembali / pasar sangat terbatas' => ['skor' => 0, 'kategori' => 'Kurang'],
        ],
    ];

    /**
     * 4 dari 7 kriteria diparameterisasi via superadmin (master/kriteria-skor-kendaraan) —
     * skornya diambil dari KriteriaSkorKendaraanModel, bukan dari SCORE_MAP di atas.
     */
    private const KELOMPOK_DINAMIS = ['kriteria_umur_kendaraan', 'kriteria_jarak_tempuh', 'kriteria_kondisi_body', 'kriteria_service_kendaraan'];

    /**
     * Nama field SCORE_MAP (versi kreditur, prefix 'kriteria_') → nilai 'kelompok' pada tabel
     * master_kriteria_skor_kendaraan (identik dgn kreda, lihat KriteriaSkorKendaraanModel::KELOMPOK).
     */
    private const FIELD_TO_KELOMPOK = [
        'kriteria_umur_kendaraan'    => 'umur_kendaraan_kriteria',
        'kriteria_jarak_tempuh'      => 'jarak_tempuh_kriteria',
        'kriteria_kondisi_body'      => 'kondisi_body',
        'kriteria_service_kendaraan' => 'service_kendaraan',
    ];

    /** Nama field SCORE_MAP → nama kolom skor_* di DB. */
    private const SKOR_COLUMN = [
        'kriteria_status_bpkb'       => 'skor_status_bpkb',
        'kriteria_jarak_tempuh'      => 'skor_jarak_tempuh',
        'kriteria_kondisi_body'      => 'skor_kondisi_body',
        'kriteria_service_kendaraan' => 'skor_service_kendaraan',
        'kriteria_umur_kendaraan'    => 'skor_umur_kendaraan',
        'kriteria_asal_merek'        => 'skor_asal_merek',
        'kriteria_marketability'     => 'skor_marketability',
    ];

    /**
     * Band kategori sbg pecahan dari total skor maksimum, supaya otomatis menyesuaikan saat
     * bobot skor kriteria dinamis diubah di superadmin. Pecahan asli: 15/16, 12/16, 8/16, 0
     * (saat total maksimum masih 16, sama seperti kreda).
     */
    public const KATEGORI_BAND = [
        ['min_fraction' => 15 / 16, 'persen' => 100.0, 'label' => 'Sangat Baik'],
        ['min_fraction' => 12 / 16, 'persen' => 90.0, 'label' => 'Baik'],
        ['min_fraction' => 8 / 16, 'persen' => 80.0, 'label' => 'Cukup'],
        ['min_fraction' => 0, 'persen' => 60.0, 'label' => 'Kurang'],
    ];

    protected KriteriaSkorKendaraanModel $kriteriaSkorModel;

    public function __construct()
    {
        parent::__construct();
        $this->kriteriaSkorModel = new KriteriaSkorKendaraanModel();
    }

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

    // ══════════════════════════════════════════════════════════
    // Data Pembanding & Scoring (referensi kreda) — TAMBAHAN, tidak dipakai oleh
    // hitungPenyesuaian()/kalkulasiTaksasi()/cekEligibilitas()/cekStatusLegal()/
    // tentukanStatusAgunan() di atas maupun hasilnya (nilai_pasar/nilai_taksasi/
    // maks_plafond/rasio_ltv/status_agunan tidak tersentuh oleh method-method di bawah ini).
    // ══════════════════════════════════════════════════════════

    /** Total skor maksimum saat ini: 3 kriteria tetap (SCORE_MAP) + 4 kriteria dinamis (master). */
    public function maxTotalSkorPembanding(): int
    {
        $tetap = 0;
        foreach (self::SCORE_MAP as $field => $opsi) {
            if (in_array($field, self::KELOMPOK_DINAMIS, true)) continue;
            $maxOpsi = 0;
            foreach ($opsi as $o) $maxOpsi = max($maxOpsi, $o['skor']);
            $tetap += $maxOpsi;
        }

        $dinamis = 0;
        foreach (self::KELOMPOK_DINAMIS as $field) {
            $dinamis += $this->kriteriaSkorModel->getMaxSkor(self::FIELD_TO_KELOMPOK[$field]);
        }

        return $tetap + $dinamis;
    }

    /**
     * Hitung skor 7 kriteria Data Pembanding & Scoring dari pilihan yang diposting form.
     * Mengembalikan skor per kriteria + total_skor + persentase_skor + kategori_skor.
     */
    public function hitungSkorPembanding(array $input): array
    {
        $hasil = [];
        $total = 0;

        foreach (self::SCORE_MAP as $field => $opsi) {
            $pilihan = (string) ($input[$field] ?? '');

            if (in_array($field, self::KELOMPOK_DINAMIS, true)) {
                $skor = $this->kriteriaSkorModel->getSkor(self::FIELD_TO_KELOMPOK[$field], $pilihan);
            } else {
                $skor = $opsi[$pilihan]['skor'] ?? 0;
            }

            $hasil[self::SKOR_COLUMN[$field]] = $skor;
            $total += $skor;
        }

        $maxTotal = $this->maxTotalSkorPembanding();
        $fraction = $maxTotal > 0 ? $total / $maxTotal : 0;

        $band = self::KATEGORI_BAND[count(self::KATEGORI_BAND) - 1];
        foreach (self::KATEGORI_BAND as $b) {
            if ($fraction >= $b['min_fraction']) {
                $band = $b;
                break;
            }
        }

        $hasil['total_skor']      = $total;
        $hasil['persentase_skor'] = $band['persen'];
        $hasil['kategori_skor']   = $band['label'];

        return $hasil;
    }

    /**
     * Valuasi CEV (Cash Equivalent Value) — referensi tambahan, TIDAK menggantikan
     * nilai_taksasi/maks_plafond/rasio_ltv/status_agunan pada tab Taksasi, dan tidak
     * pernah ditulis ke agunan.nilai_taksasi.
     *
     * nilai_indikasi_pasar_kendaraan = total_nilai_indikasi_pasar_awal × persentase_skor / 100
     * nilai_cev                      = nilai_indikasi_pasar_kendaraan × cash_equivalent_factor
     */
    public function hitungValuasiCev(int $totalIndikasiPasarAwal, float $persentaseSkor, float $cef): array
    {
        $nilaiIndikasiPasar = (int) round($totalIndikasiPasarAwal * $persentaseSkor / 100);
        $nilaiCev           = (int) round($nilaiIndikasiPasar * $cef);

        return [
            'nilai_indikasi_pasar_kendaraan' => $nilaiIndikasiPasar,
            'nilai_cev'                      => $nilaiCev,
        ];
    }
}
