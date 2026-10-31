<?php

use App\Database\Seeds\MasterSeeder;
use App\Models\DetailAgunanKendaraanModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * @internal
 */
final class DetailAgunanKendaraanScoringTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $namespace   = 'App';
    protected $refresh     = false;
    protected $migrateOnce = true;
    protected $seed        = MasterSeeder::class;

    private DetailAgunanKendaraanModel $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new DetailAgunanKendaraanModel();
    }

    private function inputMax(): array
    {
        return [
            'kriteria_status_bpkb'       => 'Asli dan sesuai dengan kendaraan/debitur',
            'kriteria_jarak_tempuh'      => '≤ 50.000 km',
            'kriteria_kondisi_body'      => 'Mulus, terawat, tidak ada kerusakan berarti',
            'kriteria_service_kendaraan' => 'Teratur sesuai standar dan terdokumentasi',
            'kriteria_umur_kendaraan'    => '≤ 2 tahun',
            'kriteria_asal_merek'        => 'Merek Jepang dengan jaringan purna jual luas',
            'kriteria_marketability'     => 'Sangat diminati pasar, mudah dijual kembali',
        ];
    }

    public function testMaxTotalSkorPembandingMatchesSeededMax(): void
    {
        // Tetap: status_bpkb(2) + asal_merek(2) + marketability(3) = 7.
        // Dinamis (dari seed): umur(3) + jarak(2) + kondisi(2) + service(2) = 9.
        $this->assertSame(16, $this->model->maxTotalSkorPembanding());
    }

    public function testHitungSkorPembandingAllCriteriaScoreCorrectly(): void
    {
        $hasil = $this->model->hitungSkorPembanding($this->inputMax());

        $this->assertSame(2, $hasil['skor_status_bpkb']);
        $this->assertSame(2, $hasil['skor_jarak_tempuh']);
        $this->assertSame(2, $hasil['skor_kondisi_body']);
        $this->assertSame(2, $hasil['skor_service_kendaraan']);
        $this->assertSame(3, $hasil['skor_umur_kendaraan']);
        $this->assertSame(2, $hasil['skor_asal_merek']);
        $this->assertSame(3, $hasil['skor_marketability']);
        $this->assertSame(16, $hasil['total_skor']);
        $this->assertSame(100.0, $hasil['persentase_skor']);
        $this->assertSame('Sangat Baik', $hasil['kategori_skor']);
    }

    public function testHitungSkorPembandingUnknownLabelScoresZero(): void
    {
        $input = array_merge($this->inputMax(), [
            'kriteria_status_bpkb'    => 'Label tidak dikenal',
            'kriteria_jarak_tempuh'   => 'Label tidak dikenal',
        ]);
        $hasil = $this->model->hitungSkorPembanding($input);

        $this->assertSame(0, $hasil['skor_status_bpkb']);
        $this->assertSame(0, $hasil['skor_jarak_tempuh']);
        // Kriteria lain tetap terhitung normal.
        $this->assertSame(3, $hasil['skor_umur_kendaraan']);
    }

    #[DataProvider('bandBoundaryProvider')]
    public function testKategoriBandBoundaries(array $input, int $expectedTotal, string $expectedKategori, float $expectedPersen): void
    {
        $hasil = $this->model->hitungSkorPembanding($input);

        $this->assertSame($expectedTotal, $hasil['total_skor']);
        $this->assertSame($expectedKategori, $hasil['kategori_skor']);
        $this->assertSame($expectedPersen, $hasil['persentase_skor']);
    }

    public static function bandBoundaryProvider(): iterable
    {
        $base = [
            'kriteria_status_bpkb'       => 'Asli dan sesuai dengan kendaraan/debitur', // 2
            'kriteria_jarak_tempuh'      => '≤ 50.000 km', // 2
            'kriteria_kondisi_body'      => 'Mulus, terawat, tidak ada kerusakan berarti', // 2
            'kriteria_service_kendaraan' => 'Teratur sesuai standar dan terdokumentasi', // 2
            'kriteria_umur_kendaraan'    => '≤ 2 tahun', // 3
            'kriteria_asal_merek'        => 'Merek Jepang dengan jaringan purna jual luas', // 2
            'kriteria_marketability'     => 'Sangat diminati pasar, mudah dijual kembali', // 3
        ];

        // total=15 (fraction 15/16, tepat di batas) → Sangat Baik.
        yield 'total 15 = Sangat Baik' => [
            array_merge($base, ['kriteria_marketability' => 'Cukup diminati dan relatif mudah dijual kembali']), // 2
            15, 'Sangat Baik', 100.0,
        ];

        // total=14 (di bawah 15/16, di atas 12/16) → Baik.
        yield 'total 14 = Baik' => [
            array_merge($base, ['kriteria_marketability' => 'Permintaan pasar terbatas']), // 1
            14, 'Baik', 90.0,
        ];

        // total=12 (fraction 12/16, tepat di batas) → Baik.
        yield 'total 12 = Baik' => [
            array_merge($base, ['kriteria_marketability' => 'Sulit dijual kembali / pasar sangat terbatas', 'kriteria_asal_merek' => 'Merek non-Jepang dengan jaringan purna jual cukup luas']), // 0 + 1
            12, 'Baik', 90.0,
        ];

        // total=11 (di bawah 12/16, di atas 8/16) → Cukup.
        yield 'total 11 = Cukup' => [
            array_merge($base, ['kriteria_marketability' => 'Sulit dijual kembali / pasar sangat terbatas', 'kriteria_asal_merek' => 'Merek dengan jaringan purna jual terbatas']), // 0 + 0
            11, 'Cukup', 80.0,
        ];

        // total=8 (fraction 8/16, tepat di batas) → Cukup.
        yield 'total 8 = Cukup' => [
            array_merge($base, [
                'kriteria_status_bpkb'   => 'Tidak asli / tidak sesuai / bermasalah', // 0
                'kriteria_asal_merek'    => 'Merek dengan jaringan purna jual terbatas', // 0
                'kriteria_marketability' => 'Sulit dijual kembali / pasar sangat terbatas', // 0
                'kriteria_service_kendaraan' => 'Pernah melakukan service tetapi tidak teratur', // 1
            ]),
            8, 'Cukup', 80.0,
        ];

        // total=7 (di bawah 8/16) → Kurang.
        yield 'total 7 = Kurang' => [
            array_merge($base, [
                'kriteria_status_bpkb'   => 'Tidak asli / tidak sesuai / bermasalah', // 0
                'kriteria_asal_merek'    => 'Merek dengan jaringan purna jual terbatas', // 0
                'kriteria_marketability' => 'Sulit dijual kembali / pasar sangat terbatas', // 0
                'kriteria_service_kendaraan' => 'Tidak pernah/tidak diketahui riwayat service', // 0
            ]),
            7, 'Kurang', 60.0,
        ];
    }

    public function testHitungValuasiCevFormula(): void
    {
        $hasil = $this->model->hitungValuasiCev(100000000, 90.0, 0.5);
        $this->assertSame(90000000, $hasil['nilai_indikasi_pasar_kendaraan']);
        $this->assertSame(45000000, $hasil['nilai_cev']);
    }

    public function testHitungValuasiCevRoundingEdgeCase(): void
    {
        $hasil = $this->model->hitungValuasiCev(100000001, 80.0, 0.33);
        // 100000001 * 80 / 100 = 80000000.8 -> round -> 80000001
        $this->assertSame(80000001, $hasil['nilai_indikasi_pasar_kendaraan']);
        // 80000001 * 0.33 = 26400000.33 -> round -> 26400000
        $this->assertSame(26400000, $hasil['nilai_cev']);
    }
}
