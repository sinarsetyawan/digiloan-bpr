<?php

use App\Models\PembandingKendaraanModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class PembandingKendaraanModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $namespace   = 'App';
    protected $refresh     = false;
    protected $migrateOnce = true;

    private PembandingKendaraanModel $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new PembandingKendaraanModel();
    }

    public function testHitungTaksasiAtVariousDiskon(): void
    {
        $this->assertSame(850000, $this->model->hitungTaksasi(1000000, 15.0));
        $this->assertSame(1000000, $this->model->hitungTaksasi(1000000, 0.0));
        $this->assertSame(0, $this->model->hitungTaksasi(1000000, 100.0));
    }

    public function testHitungRataRataTwoRows(): void
    {
        $rows = [
            ['harga_penawaran' => 100, 'harga_taksasi' => 80],
            ['harga_penawaran' => 200, 'harga_taksasi' => 180],
        ];
        $hasil = $this->model->hitungRataRata($rows);

        $this->assertSame(150, $hasil['rata_penawaran']);
        $this->assertSame(130, $hasil['rata_taksasi']);
    }

    public function testHitungRataRataEmptyReturnsZero(): void
    {
        $hasil = $this->model->hitungRataRata([]);

        $this->assertSame(0, $hasil['rata_penawaran']);
        $this->assertSame(0, $hasil['rata_taksasi']);
    }

    public function testGetByDetailOrdersByUrutanAndScopesByDetailId(): void
    {
        $this->model->insert([
            'detail_agunan_kendaraan_id' => 101, 'urutan' => 2, 'merk' => 'Honda',
            'harga_penawaran' => 1000, 'diskon_persen' => 15, 'harga_taksasi' => 850,
        ]);
        $this->model->insert([
            'detail_agunan_kendaraan_id' => 101, 'urutan' => 1, 'merk' => 'Toyota',
            'harga_penawaran' => 2000, 'diskon_persen' => 15, 'harga_taksasi' => 1700,
        ]);
        // Baris milik detail lain — tidak boleh ikut terambil.
        $this->model->insert([
            'detail_agunan_kendaraan_id' => 202, 'urutan' => 1, 'merk' => 'Suzuki',
            'harga_penawaran' => 3000, 'diskon_persen' => 15, 'harga_taksasi' => 2550,
        ]);

        $rows = $this->model->getByDetail(101);

        $this->assertCount(2, $rows);
        $this->assertSame('Toyota', $rows[0]['merk']);
        $this->assertSame(1, (int) $rows[0]['urutan']);
        $this->assertSame('Honda', $rows[1]['merk']);
        $this->assertSame(2, (int) $rows[1]['urutan']);
    }
}
