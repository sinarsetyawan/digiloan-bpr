<?php

use App\Models\KriteriaSkorKendaraanModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

/**
 * @internal
 */
final class KriteriaSkorKendaraanModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $namespace   = 'App';
    protected $refresh     = false;
    protected $migrateOnce = true;

    private KriteriaSkorKendaraanModel $model;

    protected function setUp(): void
    {
        parent::setUp();
        $this->model = new KriteriaSkorKendaraanModel();

        // Bersihkan dulu kelompok 'kondisi_body' — tanpa full DB refresh antar test class
        // (lihat $refresh di atas), kelompok ini bisa saja sudah terisi data seed dari
        // MasterSeeder milik test class lain yang berjalan dalam proses yang sama.
        $this->model->where('kelompok', 'kondisi_body')->delete();

        $this->model->insert(['kelompok' => 'kondisi_body', 'label' => 'Baik', 'skor' => 2, 'urutan' => 2, 'is_active' => 1]);
        $this->model->insert(['kelompok' => 'kondisi_body', 'label' => 'Sangat Baik', 'skor' => 3, 'urutan' => 1, 'is_active' => 1]);
        $this->model->insert(['kelompok' => 'kondisi_body', 'label' => 'Nonaktif', 'skor' => 5, 'urutan' => 3, 'is_active' => 0]);
    }

    protected function tearDown(): void
    {
        // Bersihkan lagi supaya tidak mencemari test class lain yang berbagi koneksi DB
        // yang sama dalam satu proses PHPUnit (mis. DetailAgunanKendaraanScoringTest yang
        // mengasumsikan kelompok 'kondisi_body' hanya berisi data seed MasterSeeder).
        $this->model->where('kelompok', 'kondisi_body')->delete();
        parent::tearDown();
    }

    public function testGetAktifByKelompokExcludesInactiveAndOrdersByUrutan(): void
    {
        $rows = $this->model->getAktifByKelompok('kondisi_body');

        $this->assertCount(2, $rows);
        $this->assertSame('Sangat Baik', $rows[0]['label']);
        $this->assertSame('Baik', $rows[1]['label']);
    }

    public function testGetSkorReturnsScoreForActiveLabel(): void
    {
        $this->assertSame(3, $this->model->getSkor('kondisi_body', 'Sangat Baik'));
    }

    public function testGetSkorReturnsZeroForUnknownLabel(): void
    {
        $this->assertSame(0, $this->model->getSkor('kondisi_body', 'Tidak Ada'));
    }

    public function testGetSkorReturnsZeroForInactiveLabel(): void
    {
        $this->assertSame(0, $this->model->getSkor('kondisi_body', 'Nonaktif'));
    }

    public function testGetMaxSkorReturnsHighestActiveSkor(): void
    {
        // 'Nonaktif' skor=5 tidak aktif, jadi maksimum aktif adalah 3 ('Sangat Baik').
        $this->assertSame(3, $this->model->getMaxSkor('kondisi_body'));
    }

    public function testGetMaxSkorReturnsZeroForEmptyKelompok(): void
    {
        // Pakai nama kelompok yang tidak pernah diisi oleh siapa pun (termasuk MasterSeeder
        // milik test class lain yang berbagi koneksi DB yang sama dalam satu proses PHPUnit),
        // supaya hasilnya pasti 0 terlepas dari urutan eksekusi test.
        $this->assertSame(0, $this->model->getMaxSkor('kelompok_tidak_pernah_diisi'));
    }
}
