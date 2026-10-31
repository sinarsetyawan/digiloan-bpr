<?php

use App\Database\Seeds\MasterSeeder;
use App\Models\AgunanModel;
use App\Models\DetailAgunanKendaraanModel;
use App\Models\PembandingKendaraanModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * Test regresi utama: memastikan tab "Data Pembanding & Scoring" yang baru bersifat
 * ADDITIVE ONLY — metodologi haircut/LTV lama (nilai_pasar/nilai_taksasi/maks_plafond/
 * rasio_ltv/status_agunan/agunan.nilai_taksasi) tidak tersentuh oleh kode baru.
 *
 * Catatan: upload foto (pembanding[i][foto], foto_objek) TIDAK diuji di sini — FeatureTestTrait
 * bawaan CI4 tidak menyediakan helper untuk mensimulasikan $_FILES multipart upload, sehingga
 * jalur upload foto perlu diverifikasi manual/browser (lihat bagian Verifikasi pada rencana).
 *
 * @internal
 */
final class AgunanKendaraanStoreTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace   = 'App';
    protected $refresh     = false;
    protected $migrateOnce = true;
    protected $seed        = MasterSeeder::class;

    private const ANALIS_ID = 501;
    private const CABANG_ID = 1;

    private AgunanModel $agunanModel;
    private DetailAgunanKendaraanModel $kendaraanModel;
    private PembandingKendaraanModel $pembandingModel;
    private int $agunanId;
    private int $pengajuanId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->agunanModel     = new AgunanModel();
        $this->kendaraanModel  = new DetailAgunanKendaraanModel();
        $this->pembandingModel = new PembandingKendaraanModel();

        $this->db->table('pengajuan')->insert([
            'debitur_id'         => 1,
            'cabang_id'          => self::CABANG_ID,
            'produk_kredit_id'   => 1,
            'status'             => 'UNDER_REVIEW',
            'plafond_diajukan'   => 50000000,
            'assigned_analis_id' => self::ANALIS_ID,
            'created_at'         => date('Y-m-d H:i:s'),
            'updated_at'         => date('Y-m-d H:i:s'),
        ]);
        $this->pengajuanId = (int) $this->db->insertID();

        $this->agunanId = $this->agunanModel->insert([
            'pengajuan_id'  => $this->pengajuanId,
            'jenis_agunan'  => 'Kendaraan',
            'jumlah'        => 1,
            'nilai_taksasi' => 999999, // sentinel awal, harus tertimpa oleh nilai_taksasi hasil kalkulasi lama
        ], true);
    }

    private function sessionAnalis(): array
    {
        return [
            'isLoggedIn' => true,
            'user_id'    => self::ANALIS_ID,
            'role'       => 'analis',
            'cabang_id'  => self::CABANG_ID,
        ];
    }

    /**
     * Payload lengkap: field metodologi lama (eligibility/legal/haircut-LTV) + field baru
     * Data Pembanding & Scoring. Semua kondisi dipilih supaya lolos (LAYAK) dan nilai_cev
     * hasil hitungan sengaja dibuat BERBEDA dari nilai_taksasi lama.
     */
    private function fullPayload(): array
    {
        return [
            // Identitas & eligibility (metodologi lama)
            'jenis' => 'Mobil', 'merk' => 'Toyota', 'tipe' => 'Avanza', 'varian' => 'G',
            'tahun_pembuatan' => 2020, 'warna' => 'Hitam', 'no_polisi' => 'B1234XYZ',
            'no_rangka' => 'RANGKA123', 'no_mesin' => 'MESIN123', 'transmisi' => 'Manual',
            'bahan_bakar' => 'Bensin', 'kilometer' => 30000,
            'tahun_jatuh_tempo' => 2027, // usia = 7 th, <= usia_max_mobil default 15 -> eligible
            // Kepemilikan
            'nama_pemilik_bpkb' => 'Budi', 'nik_pemilik' => '1234567890123456',
            'hubungan_debitur' => 'Sendiri', 'alamat_pemilik' => 'Jl. Test No. 1',
            // Survey (metodologi lama, adj semua netral)
            'kondisi_body' => 'Baik', 'kondisi_mesin' => 'Baik', 'kondisi_ban' => 'Baik',
            'kondisi_interior' => 'Baik', 'kondisi_dokumen' => 'Lengkap', 'catatan_survey' => 'Kondisi baik',
            // Verifikasi legal (metodologi lama, semua lolos)
            'status_leasing' => 'Bebas', 'status_blokir' => 'Tidak diblokir',
            'cek_fisik_rangka' => 'Sesuai', 'cek_fisik_mesin' => 'Sesuai',
            'keaslian_bpkb' => 'Asli', 'nama_sesuai_debitur' => 'Sama',
            // Taksasi (metodologi lama)
            'sumber_harga' => 'OLX', 'harga_referensi' => 100000000, 'haircut' => 20,
            // ── Data Pembanding & Scoring (baru) ──
            'pembanding' => [
                1 => ['merk' => 'Toyota', 'model' => 'Avanza', 'tahun' => 2019, 'harga_penawaran' => 100000000, 'diskon_persen' => 15],
                2 => ['merk' => 'Toyota', 'model' => 'Avanza', 'tahun' => 2019, 'harga_penawaran' => 90000000, 'diskon_persen' => 10],
            ],
            'kriteria_status_bpkb'       => 'Asli dan sesuai dengan kendaraan/debitur',
            'kriteria_jarak_tempuh'      => '≤ 50.000 km',
            'kriteria_kondisi_body'      => 'Mulus, terawat, tidak ada kerusakan berarti',
            'kriteria_service_kendaraan' => 'Teratur sesuai standar dan terdokumentasi',
            'kriteria_umur_kendaraan'    => '≤ 2 tahun',
            'kriteria_asal_merek'        => 'Merek Jepang dengan jaringan purna jual luas',
            'kriteria_marketability'     => 'Sangat diminati pasar, mudah dijual kembali',
            'catatan_survey_scoring'     => 'Catatan scoring',
            'harga_kendaraan_objek'      => 95000000,
            'objek_sumber_informasi'     => 'Debitur',
            'cash_equivalent_factor'     => 0.4,
        ];
    }

    public function testKendaraanStoreComputesScoringAdditivelyWithoutTouchingLegacyValuation(): void
    {
        $response = $this->withSession($this->sessionAnalis())
            ->post('analis/agunan/kendaraan/store/' . hid_encode($this->agunanId), $this->fullPayload());

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Detail agunan kendaraan berhasil disimpan.');

        $detail = $this->kendaraanModel->findByAgunan($this->agunanId);
        $this->assertNotNull($detail);

        // (b) 2 baris pembanding, harga_taksasi dihitung ulang server (bukan dari client).
        $rows = $this->pembandingModel->getByDetail((int) $detail['id']);
        $this->assertCount(2, $rows);
        $this->assertSame(85000000, (int) $rows[0]['harga_taksasi']); // 100.000.000 * (1-0.15)
        $this->assertSame(81000000, (int) $rows[1]['harga_taksasi']); // 90.000.000 * (1-0.10)

        // (c) Kolom scoring & CEV baru sesuai hitungan manual.
        $this->assertSame(2, (int) $detail['skor_status_bpkb']);
        $this->assertSame(2, (int) $detail['skor_jarak_tempuh']);
        $this->assertSame(2, (int) $detail['skor_kondisi_body']);
        $this->assertSame(2, (int) $detail['skor_service_kendaraan']);
        $this->assertSame(3, (int) $detail['skor_umur_kendaraan']);
        $this->assertSame(2, (int) $detail['skor_asal_merek']);
        $this->assertSame(3, (int) $detail['skor_marketability']);
        $this->assertSame(16, (int) $detail['total_skor']);
        $this->assertSame('Sangat Baik', $detail['kategori_skor']);
        $this->assertSame(83000000, (int) $detail['total_nilai_indikasi_pasar_awal']); // rata2(85jt,81jt)
        $this->assertSame(83000000, (int) $detail['nilai_indikasi_pasar_kendaraan']); // x 100%
        $this->assertSame(33200000, (int) $detail['nilai_cev']); // 83.000.000 * 0.4
        $this->assertSame(95000000, (int) $detail['harga_kendaraan_objek']);

        // (d) REGRESSION GUARD — kolom metodologi lama tetap sesuai hitungan lama, tidak berubah.
        $this->assertSame(0.0, (float) $detail['total_penyesuaian']);
        $this->assertSame(100000000, (int) $detail['nilai_pasar']);
        $this->assertSame(80.0, (float) $detail['persen_likuidasi']);
        $this->assertSame(80000000, (int) $detail['nilai_likuidasi']);
        $this->assertSame(100000000, (int) $detail['nilai_taksasi']);
        $this->assertSame(80000000, (int) $detail['maks_plafond']);
        $this->assertSame(50.0, (float) $detail['rasio_ltv']);
        $this->assertSame('LAYAK', $detail['status_agunan']);
        $this->assertSame(1, (int) $detail['eligible']);
        $this->assertSame(7, (int) $detail['usia_jatuh_tempo']);
        $this->assertSame('BEBAS', $detail['status_legal']);

        // (e) REGRESSION GUARD PALING TAJAM — agunan.nilai_taksasi tetap dari metodologi lama,
        // TIDAK ditimpa oleh nilai_cev (berbeda dgn kreda yang menimpanya).
        $agunan = $this->agunanModel->find($this->agunanId);
        $this->assertSame(100000000, (int) $agunan['nilai_taksasi']);
        $this->assertNotSame((int) $agunan['nilai_taksasi'], (int) $detail['nilai_cev']);
    }

    public function testKendaraanStoreDeletesThenReinsertsPembandingRowsOnResubmit(): void
    {
        $this->withSession($this->sessionAnalis())
            ->post('analis/agunan/kendaraan/store/' . hid_encode($this->agunanId), $this->fullPayload());

        $detail = $this->kendaraanModel->findByAgunan($this->agunanId);
        $this->assertCount(2, $this->pembandingModel->getByDetail((int) $detail['id']));

        $secondPayload = $this->fullPayload();
        $secondPayload['pembanding'] = [
            1 => ['merk' => 'Honda', 'model' => 'Jazz', 'tahun' => 2018, 'harga_penawaran' => 50000000, 'diskon_persen' => 20],
            2 => ['merk' => 'Honda', 'model' => 'Jazz', 'tahun' => 2018, 'harga_penawaran' => 60000000, 'diskon_persen' => 25],
        ];
        $this->withSession($this->sessionAnalis())
            ->post('analis/agunan/kendaraan/store/' . hid_encode($this->agunanId), $secondPayload);

        $rows = $this->pembandingModel->getByDetail((int) $detail['id']);
        $this->assertCount(2, $rows); // tetap 2, bukan 4 -> membuktikan delete-then-reinsert
        $this->assertSame('Honda', $rows[0]['merk']);
        $this->assertSame(40000000, (int) $rows[0]['harga_taksasi']); // 50jt * (1-0.20)
        $this->assertSame('Honda', $rows[1]['merk']);
        $this->assertSame(45000000, (int) $rows[1]['harga_taksasi']); // 60jt * (1-0.25)
    }

    public function testDeleteAgunanCascadesPembandingRowsAndPhotos(): void
    {
        $this->withSession($this->sessionAnalis())
            ->post('analis/agunan/kendaraan/store/' . hid_encode($this->agunanId), $this->fullPayload());

        $detail = $this->kendaraanModel->findByAgunan($this->agunanId);
        $this->assertCount(2, $this->pembandingModel->getByDetail((int) $detail['id']));

        $this->withSession($this->sessionAnalis())
            ->get('analis/agunan/delete/' . hid_encode($this->agunanId));

        $this->assertCount(0, $this->pembandingModel->getByDetail((int) $detail['id']));
        $this->assertNull($this->kendaraanModel->findByAgunan($this->agunanId));
        $this->assertNull($this->agunanModel->find($this->agunanId));
    }
}
