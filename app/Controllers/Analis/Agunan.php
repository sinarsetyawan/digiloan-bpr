<?php

namespace App\Controllers\Analis;

use App\Controllers\BaseController;
use App\Models\AgunanModel;
use App\Models\DetailAgunanTanahModel;
use App\Models\SertifikatAgunanModel;
use App\Models\PbgAgunanModel;
use App\Models\PembandingAgunanModel;
use App\Models\DetailAgunanBangunanModel;
use App\Models\BeritaAcaraTaksasiModel;
use App\Models\DetailAgunanKendaraanModel;
use App\Models\DokumenAgunanKendaraanModel;
use App\Models\ParameterSistemModel;
use App\Models\PengajuanModel;
use App\Models\PembandingKendaraanModel;
use App\Models\KriteriaSkorKendaraanModel;

class Agunan extends BaseController
{
    protected AgunanModel $agunanModel;
    protected DetailAgunanTanahModel $detailModel;
    protected SertifikatAgunanModel $sertifikatModel;
    protected PbgAgunanModel $pbgModel;
    protected PembandingAgunanModel $pembandingModel;
    protected DetailAgunanBangunanModel $bangunanModel;
    protected BeritaAcaraTaksasiModel $batjModel;
    protected DetailAgunanKendaraanModel $kendaraanModel;
    protected DokumenAgunanKendaraanModel $dokumenKendaraanModel;
    protected ParameterSistemModel $parameterModel;
    protected PengajuanModel $pengajuanModel;
    protected PembandingKendaraanModel $pembandingKendaraanModel;
    protected KriteriaSkorKendaraanModel $kriteriaSkorModel;

    public function __construct()
    {
        $this->agunanModel             = new AgunanModel();
        $this->detailModel             = new DetailAgunanTanahModel();
        $this->sertifikatModel         = new SertifikatAgunanModel();
        $this->pbgModel                = new PbgAgunanModel();
        $this->pembandingModel         = new PembandingAgunanModel();
        $this->bangunanModel           = new DetailAgunanBangunanModel();
        $this->batjModel               = new BeritaAcaraTaksasiModel();
        $this->kendaraanModel          = new DetailAgunanKendaraanModel();
        $this->dokumenKendaraanModel   = new DokumenAgunanKendaraanModel();
        $this->parameterModel          = new ParameterSistemModel();
        $this->pengajuanModel          = new PengajuanModel();
        $this->pembandingKendaraanModel = new PembandingKendaraanModel();
        $this->kriteriaSkorModel        = new KriteriaSkorKendaraanModel();
    }

    public function index(string $hash)
    {
        $pengajuanId = hid_decode($hash);
        $pengajuan   = $this->getPengajuanOrFail($pengajuanId, false);
        if (! $pengajuan) {
            return redirect()->to('/analis/antrian')->with('error', 'Pengajuan tidak ditemukan atau tidak bisa diakses.');
        }

        $agunanList = $this->agunanModel->findByPengajuan($pengajuanId);

        return view('analis/agunan/index', [
            'page_title'    => 'Daftar Agunan',
            'page_subtitle' => 'No. Aplikasi: ' . ($pengajuan['no_aplikasi'] ?? '—'),
            'pengajuan'     => $pengajuan,
            'agunan'        => $agunanList,
        ]);
    }

    public function create(string $hash)
    {
        $pengajuanId = hid_decode($hash);
        $pengajuan   = $this->getPengajuanOrFail($pengajuanId);
        if (! $pengajuan) {
            return redirect()->to('/analis/antrian')->with('error', 'Pengajuan tidak ditemukan atau tidak bisa diakses.');
        }

        return view('analis/agunan/form', [
            'page_title' => 'Tambah Agunan',
            'pengajuan'  => $pengajuan,
        ]);
    }

    public function store(string $hash)
    {
        $pengajuanId = hid_decode($hash);
        $pengajuan   = $this->getPengajuanOrFail($pengajuanId);
        if (! $pengajuan) {
            return redirect()->to('/analis/antrian')->with('error', 'Pengajuan tidak ditemukan atau tidak bisa diakses.');
        }

        if (! $this->validate(['jenis_agunan' => 'required|max_length[50]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->agunanModel->insert([
            'pengajuan_id' => $pengajuanId,
            'jenis_agunan' => $this->request->getPost('jenis_agunan'),
            'jumlah'       => 1,
            'nilai_taksasi'=> 0,
            'created_by'   => (int) session('user_id'),
        ]);
        $agunanId = $this->agunanModel->getInsertID();
        audit_log('agunan', $agunanId, 'create', null, ['pengajuan_id' => $pengajuanId]);

        $jenis = $this->request->getPost('jenis_agunan');
        if (in_array($jenis, ['Tanah Kosong', 'Tanah & Bangunan'], true)) {
            return redirect()->to('/analis/agunan/detail/' . hid_encode($agunanId));
        }
        if ($jenis === 'Kendaraan') {
            return redirect()->to('/analis/agunan/kendaraan/' . hid_encode($agunanId));
        }

        return redirect()->to('/analis/agunan/' . hid_encode($pengajuanId))
            ->with('success', 'Agunan ditambahkan. Detail agunan jenis ini akan dikembangkan pada fase berikutnya.');
    }

    public function detail(string $hash)
    {
        $agunanId  = hid_decode($hash);
        $agunan    = $this->agunanModel->find($agunanId);
        if ($agunan === null) {
            return redirect()->to('/analis/antrian')->with('error', 'Agunan tidak ditemukan.');
        }

        $pengajuan = $this->getPengajuanOrFail((int) $agunan['pengajuan_id'], false);
        if (! $pengajuan) {
            return redirect()->to('/analis/antrian')->with('error', 'Akses ditolak.');
        }

        $detail         = $this->detailModel->findByAgunan($agunanId);
        $sertifikats    = $detail ? $this->sertifikatModel->getByDetail($detail['id']) : [];
        $pbg            = $detail ? $this->pbgModel->findByDetail($detail['id']) : null;
        $pembandings    = $detail ? $this->pembandingModel->getByDetail($detail['id']) : [];
        $detailBangunan = $this->bangunanModel->findByAgunan($agunanId);
        $batj           = $this->batjModel->findByAgunan($agunanId);

        return view('analis/agunan/detail_tanah', [
            'page_title'     => 'Detail Agunan — ' . esc($agunan['jenis_agunan']),
            'page_subtitle'  => 'No. Aplikasi: ' . ($pengajuan['no_aplikasi'] ?? '—'),
            'agunan'         => $agunan,
            'pengajuan'      => $pengajuan,
            'detail'         => $detail,
            'sertifikats'    => $sertifikats,
            'pbg'            => $pbg,
            'pembandings'    => $pembandings,
            'detailBangunan' => $detailBangunan,
            'batj'           => $batj,
        ]);
    }

    public function detailStore(string $hash)
    {
        $agunanId = hid_decode($hash);
        $agunan   = $this->agunanModel->find($agunanId);
        if ($agunan === null) {
            return redirect()->to('/analis/antrian')->with('error', 'Agunan tidak ditemukan.');
        }

        $pengajuan = $this->getPengajuanOrFail((int) $agunan['pengajuan_id']);
        if (! $pengajuan) {
            return redirect()->to('/analis/antrian')->with('error', 'Akses ditolak.');
        }

        $input     = $this->request->getPost();
        $plafond   = (int) ($pengajuan['plafond_diajukan'] ?? 0);

        // Tahun penilaian: ambil dari tanggal_survey bila ada, jika tidak pakai tahun berjalan.
        $tahunPenilaian = ! empty($input['tanggal_survey'])
            ? (int) date('Y', strtotime((string) $input['tanggal_survey']))
            : (int) date('Y');

        // Hitung indikasi/m² tiap pembanding (§3.1 Tahap A–B) lalu pembobotan (Tahap C).
        // Bila Σbobot = 100% & menghasilkan nilai, nilai itu jadi sumber nilai_indikasi_tanah
        // (override input manual). Hasil per-pembanding disimpan ulang di loop simpan di bawah.
        // idx 0 = obyek penilaian (urutan 0), idx 1 & 2 = pembanding (urutan 1 & 2).
        $pembandingRaw  = $this->request->getPost('pembanding') ?? [];
        $pembandingCalc = [];
        foreach (array_slice($pembandingRaw, 0, 3, true) as $idx => $p) {
            $pembandingCalc[$idx] = $this->pembandingModel->hitungIndikasiM2($p, $tahunPenilaian);
        }
        // Pembobotan hanya dari pembanding (obyek dikecualikan).
        $comparables = array_filter($pembandingCalc, static fn ($k) => $k > 0, ARRAY_FILTER_USE_KEY);
        $pembobotan  = $this->pembandingModel->hitungPembobotan($comparables);
        if ($pembobotan['valid'] && $pembobotan['nilai_indikasi_tanah'] > 0) {
            $input['nilai_indikasi_tanah'] = $pembobotan['nilai_indikasi_tanah'];
        }

        // Cost approach bangunan (§3.2). Hanya untuk Tanah & Bangunan. Bila menghasilkan
        // nilai pasar/m² (J54), nilai itu jadi sumber nilai_indikasi_bangunan (override input manual).
        $bangunanCalc = null;
        if ($agunan['jenis_agunan'] === 'Tanah & Bangunan') {
            $bangunanRaw  = $this->request->getPost('bangunan') ?? [];
            $bangunanCalc = $this->bangunanModel->kalkulasiCostApproach($bangunanRaw, $tahunPenilaian);
            if (($bangunanCalc['nilai_pasar_bangunan_m2_bulat'] ?? 0) > 0) {
                $input['nilai_indikasi_bangunan'] = $bangunanCalc['nilai_pasar_bangunan_m2_bulat'];
            }
        }

        $kalkulasi = $this->detailModel->kalkulasiTaksasi($input, $plafond);

        $d = function (string $k) use ($input): ?string {
            $v = $input[$k] ?? null;
            return ($v === '' || $v === null) ? null : (string) $v;
        };
        $n = function (string $k) use ($input): int {
            return (int) ($input[$k] ?? 0);
        };
        $f = function (string $k) use ($input): float {
            return (float) ($input[$k] ?? 0);
        };
        // Batasi nilai agar tidak overflow kolom DECIMAL (mis. adj_*/discount/bobot DECIMAL(5,4) → ±9.9999).
        $clamp = static fn ($v, float $max): float => max(-$max, min($max, (float) $v));

        $detailData = [
            'agunan_id'               => $agunanId,
            'nama_penilai'            => $d('nama_penilai'),
            'tanggal_survey'          => $d('tanggal_survey'),
            'tanggal_pemeriksaan'     => $d('tanggal_pemeriksaan'),
            'nama_jalan'              => $d('nama_jalan'),
            'kelurahan'               => $d('kelurahan'),
            'kecamatan'               => $d('kecamatan'),
            'kabupaten'               => $d('kabupaten'),
            'provinsi'                => $d('provinsi'),
            'batas_utara'             => $d('batas_utara'),
            'batas_timur'             => $d('batas_timur'),
            'batas_selatan'           => $d('batas_selatan'),
            'batas_barat'             => $d('batas_barat'),
            'lebar_jalan_masuk'       => $f('lebar_jalan_masuk'),
            'lebar_jalan_lingkungan'  => $f('lebar_jalan_lingkungan'),
            'luas_tanah'              => $f('luas_tanah'),
            'nilai_indikasi_tanah'    => $n('nilai_indikasi_tanah'),
            'taksasi_tanah'           => $kalkulasi['taksasi_tanah'],
            'luas_bangunan'           => $f('luas_bangunan'),
            'nilai_indikasi_bangunan' => $n('nilai_indikasi_bangunan'),
            'taksasi_bangunan'        => $kalkulasi['taksasi_bangunan'],
            'total_nilai_taksasi'     => $kalkulasi['total_nilai_taksasi'],
            'persen_likuidasi'        => $f('persen_likuidasi'),
            'maks_plafond'            => $kalkulasi['maks_plafond'],
            'rasio_ltv'               => $kalkulasi['rasio_ltv'],
        ];

        $existing = $this->detailModel->findByAgunan($agunanId);
        if ($existing) {
            $this->detailModel->update($existing['id'], $detailData);
            $detailId = $existing['id'];
            audit_log('detail_agunan_tanah', $detailId, 'update', $existing, $detailData);
        } else {
            $this->detailModel->insert($detailData);
            $detailId = $this->detailModel->getInsertID();
            audit_log('detail_agunan_tanah', $detailId, 'create', null, $detailData);
        }

        $this->agunanModel->update($agunanId, ['nilai_taksasi' => $kalkulasi['total_nilai_taksasi']]);

        $this->sertifikatModel->where('detail_agunan_id', $detailId)->delete();
        $sertifikatList = $this->request->getPost('sertifikat') ?? [];
        foreach (array_slice($sertifikatList, 0, 2) as $idx => $s) {
            if (empty($s['no_sertifikat']) && empty($s['nama_pemegang_hak'])) continue;
            $this->sertifikatModel->insert([
                'detail_agunan_id'  => $detailId,
                'urutan'            => $idx + 1,
                'jenis_sertifikat'  => $s['jenis_sertifikat'] ?? null,
                'no_sertifikat'     => $s['no_sertifikat'] ?? null,
                'nama_pemegang_hak' => $s['nama_pemegang_hak'] ?? null,
                'no_telp_pemegang_hak'  => $s['no_telp_pemegang_hak'] ?? null,
                'hubungan_pemegang_hak' => $s['hubungan_pemegang_hak'] ?? null,
                'tanggal_sertifikat'=> ! empty($s['tanggal_sertifikat']) ? $s['tanggal_sertifikat'] : null,
                'tgl_berakhir'      => ! empty($s['tgl_berakhir']) ? $s['tgl_berakhir'] : null,
                'luas_tanah'        => (float) ($s['luas_tanah'] ?? 0),
            ]);
        }

        $pbgRaw = $this->request->getPost('pbg') ?? [];
        if (! empty($pbgRaw['no_pbg']) || ! empty($pbgRaw['nama_di_pbg'])) {
            $pbgSafe = [
                'detail_agunan_id'       => $detailId,
                'no_pbg'                 => $pbgRaw['no_pbg'] ?? null,
                'nama_di_pbg'            => $pbgRaw['nama_di_pbg'] ?? null,
                'tanggal_pbg'            => ! empty($pbgRaw['tanggal_pbg']) ? $pbgRaw['tanggal_pbg'] : null,
                'luas_bangunan_pbg'      => (float) ($pbgRaw['luas_bangunan_pbg'] ?? 0),
                'luas_bangunan_aktual'   => (float) ($pbgRaw['luas_bangunan_aktual'] ?? 0),
                'luas_tanah_pbg'         => (float) ($pbgRaw['luas_tanah_pbg'] ?? 0),
                'luas_tanah_sertifikat'  => (float) ($pbgRaw['luas_tanah_sertifikat'] ?? 0),
            ];
            $pbgExisting = $this->pbgModel->findByDetail($detailId);
            if ($pbgExisting) {
                $this->pbgModel->update($pbgExisting['id'], $pbgSafe);
            } else {
                $this->pbgModel->insert($pbgSafe);
            }
        }

        // Foto lama per urutan (carry-forward bila tidak ada upload baru saat re-save).
        $fotoLama = [];
        foreach ($this->pembandingModel->getByDetail($detailId) as $old) {
            if (! empty($old['foto_path'])) {
                $fotoLama[(int) $old['urutan']] = $old['foto_path'];
            }
        }

        $this->pembandingModel->where('detail_agunan_id', $detailId)->delete();
        foreach ($pembandingCalc as $idx => $p) {
            $isObyek = ($idx === 0);

            // Foto: upload baru → simpan; jika tidak → pertahankan foto lama.
            $fotoPath = $fotoLama[$idx] ?? null;
            $file     = $this->request->getFile("pembanding.$idx.foto");
            if ($file && $file->isValid() && ! $file->hasMoved()
                && in_array(strtolower((string) $file->getExtension()), ['jpg', 'jpeg', 'png'], true)
                && $file->getSizeByUnit('kb') <= 5120) {
                $fotoDir = WRITEPATH . 'uploads/agunan/' . $agunanId . '/pembanding';
                if (! is_dir($fotoDir)) {
                    mkdir($fotoDir, 0775, true);
                }
                $newName = $file->getRandomName();
                $file->move($fotoDir, $newName);
                if (! empty($fotoLama[$idx]) && is_file(WRITEPATH . $fotoLama[$idx])) {
                    @unlink(WRITEPATH . $fotoLama[$idx]);
                }
                $fotoPath = 'uploads/agunan/' . $agunanId . '/pembanding/' . $newName;
            }

            // Obyek selalu disimpan (urutan 0); pembanding kosong (tanpa kontak/harga/foto) dilewati.
            if (! $isObyek && empty($p['nama_yang_dihubungi']) && empty($p['harga_penawaran']) && empty($fotoPath)) continue;
            $row = [
                'detail_agunan_id'        => $detailId,
                'urutan'                  => $idx, // 0=obyek, 1=pembanding 1, 2=pembanding 2
                'alamat'                  => $p['alamat'] ?? null,
                'jarak'                   => (float) ($p['jarak'] ?? 0),
                'nama_yang_dihubungi'     => $p['nama_yang_dihubungi'] ?? null,
                'no_telepon'              => $p['no_telepon'] ?? null,
                'luas_tanah'              => (float) ($p['luas_tanah'] ?? 0),
                'luas_bangunan'           => (float) ($p['luas_bangunan'] ?? 0),
                'jenis_sertifikat'        => $p['jenis_sertifikat'] ?? null,
                'harga_penawaran'         => (int) ($p['harga_penawaran'] ?? 0),
                'bentuk_tanah'            => $p['bentuk_tanah'] ?? null,
                'lebar_depan'             => $clamp($p['lebar_depan'] ?? 0, 9999.99),
                'lebar_jalan'             => $clamp($p['lebar_jalan'] ?? 0, 9999.99),
                'letak_tanah'             => $p['letak_tanah'] ?? null,
                'kontur_tanah'            => $p['kontur_tanah'] ?? null,
                'kondisi_tanah'           => $p['kondisi_tanah'] ?? null,
                'peruntukan'              => $p['peruntukan'] ?? null,
                'harga_bangunan_baru_m2'  => (int) ($p['harga_bangunan_baru_m2'] ?? 0),
                'tahun_renovasi'          => ! empty($p['tahun_renovasi']) ? (int) $p['tahun_renovasi'] : null,
                'discount'                => $clamp($p['discount'] ?? 0, 9.9999),
                // Obyek tidak ikut pembobotan/indikasi → nol.
                'bobot'                      => $isObyek ? 0 : $clamp($p['bobot'] ?? 0, 9.9999),
                'indikasi_nilai_properti'    => $isObyek ? 0 : (int) ($p['indikasi_nilai_properti'] ?? 0),
                'indikasi_pasar_bangunan_m2' => $isObyek ? 0 : (int) ($p['indikasi_pasar_bangunan_m2'] ?? 0),
                'indikasi_pasar_bangunan'    => $isObyek ? 0 : (int) ($p['indikasi_pasar_bangunan'] ?? 0),
                'indikasi_nilai_tanah'       => $isObyek ? 0 : (int) ($p['indikasi_nilai_tanah'] ?? 0),
                'indikasi_nilai_tanah_m2'    => $isObyek ? 0 : (int) ($p['indikasi_nilai_tanah_m2'] ?? 0),
                'nilai_indikasi_tanah_m2'    => $isObyek ? 0 : (int) ($p['nilai_indikasi_tanah_m2'] ?? 0),
                'foto_path'                  => $fotoPath,
            ];
            foreach (PembandingAgunanModel::ADJ_FIELDS as $adj) {
                $row[$adj] = $isObyek ? 0 : $clamp($p[$adj] ?? 0, 9.9999);
            }
            $this->pembandingModel->insert($row);
        }

        // Detail bangunan (cost approach) — hanya Tanah & Bangunan, keyed agunan_id.
        if ($bangunanCalc !== null) {
            $bangunanData = [
                'agunan_id'                     => $agunanId,
                'luas_lt1'                      => (float) ($bangunanCalc['luas_lt1'] ?? 0),
                'luas_lt2'                      => (float) ($bangunanCalc['luas_lt2'] ?? 0),
                'luas_lt3'                      => (float) ($bangunanCalc['luas_lt3'] ?? 0),
                'luas_total'                    => (float) ($bangunanCalc['luas_total'] ?? 0),
                'biaya_standar_m2'              => (int) ($bangunanCalc['biaya_standar_m2'] ?? 0),
                'harga_satuan_lt1'              => (int) ($bangunanCalc['harga_satuan_lt1'] ?? 0),
                'harga_satuan_lt2'              => (int) ($bangunanCalc['harga_satuan_lt2'] ?? 0),
                'harga_satuan_lt3'              => (int) ($bangunanCalc['harga_satuan_lt3'] ?? 0),
                'volume_total'                  => (float) ($bangunanCalc['volume_total'] ?? 0),
                'biaya_baru_m2'                 => (int) ($bangunanCalc['biaya_baru_m2'] ?? 0),
                'rcn'                           => (int) ($bangunanCalc['rcn'] ?? 0),
                'umur_ekonomis'                 => (int) ($bangunanCalc['umur_ekonomis'] ?? 0),
                'tahun_dibangun'                => ! empty($bangunanCalc['tahun_dibangun']) ? (int) $bangunanCalc['tahun_dibangun'] : null,
                'persen_pemeliharaan'           => $clamp($bangunanCalc['persen_pemeliharaan'] ?? 0, 9.9999),
                'persen_lain'                   => $clamp($bangunanCalc['persen_lain'] ?? 0, 9.9999),
                'persen_penyusutan'             => $clamp($bangunanCalc['persen_penyusutan'] ?? 0, 99.9999),
                'nilai_pasar_bangunan'          => (int) ($bangunanCalc['nilai_pasar_bangunan'] ?? 0),
                'nilai_pasar_bangunan_m2'       => (int) ($bangunanCalc['nilai_pasar_bangunan_m2'] ?? 0),
                'nilai_pasar_bangunan_m2_bulat' => (int) ($bangunanCalc['nilai_pasar_bangunan_m2_bulat'] ?? 0),
            ];
            $bangunanExisting = $this->bangunanModel->findByAgunan($agunanId);
            if ($bangunanExisting) {
                $this->bangunanModel->update($bangunanExisting['id'], $bangunanData);
                audit_log('detail_agunan_bangunan', (int) $bangunanExisting['id'], 'update', $bangunanExisting, $bangunanData);
            } else {
                $this->bangunanModel->insert($bangunanData);
                audit_log('detail_agunan_bangunan', $this->bangunanModel->getInsertID(), 'create', null, $bangunanData);
            }
        }

        // Berita Acara Taksasi (BATJ) — keyed agunan_id, disimpan bila ada isian.
        $batjRaw = $this->request->getPost('batj') ?? [];
        if (array_filter($batjRaw, static fn ($v) => $v !== '' && $v !== null)) {
            $batjData = [
                'agunan_id'              => $agunanId,
                'tanggal_ba'             => ! empty($batjRaw['tanggal_ba']) ? $batjRaw['tanggal_ba'] : null,
                'pelaksana_analis'       => $batjRaw['pelaksana_analis'] ?? null,
                'kepala_unit'            => $batjRaw['kepala_unit'] ?? null,
                'pendamping'             => $batjRaw['pendamping'] ?? null,
                'hubungan_pemilik'       => $batjRaw['hubungan_pemilik'] ?? null,
                'tujuan_fasilitas'       => $batjRaw['tujuan_fasilitas'] ?? null,
                'no_surat_permohonan'    => $batjRaw['no_surat_permohonan'] ?? null,
                'tgl_surat'              => ! empty($batjRaw['tgl_surat']) ? $batjRaw['tgl_surat'] : null,
                'asumsi_syarat'          => $batjRaw['asumsi_syarat'] ?? null,
                'kesimpulan_rekomendasi' => $batjRaw['kesimpulan_rekomendasi'] ?? null,
            ];
            $batjExisting = $this->batjModel->findByAgunan($agunanId);
            if ($batjExisting) {
                $this->batjModel->update($batjExisting['id'], $batjData);
            } else {
                $this->batjModel->insert($batjData);
            }
        }

        return redirect()->to('/analis/agunan/detail/' . hid_encode((int) $agunan['id']))
            ->with('success', 'Detail agunan berhasil disimpan.');
    }

    // ════════════════════════════════════════════════════════════
    // AGUNAN KENDARAAN
    // ════════════════════════════════════════════════════════════

    public function kendaraan(string $hash)
    {
        $agunanId = hid_decode($hash);
        $agunan   = $this->agunanModel->find($agunanId);
        if ($agunan === null) {
            return redirect()->to('/analis/antrian')->with('error', 'Agunan tidak ditemukan.');
        }

        $pengajuan = $this->getPengajuanOrFail((int) $agunan['pengajuan_id'], false);
        if (! $pengajuan) {
            return redirect()->to('/analis/antrian')->with('error', 'Akses ditolak.');
        }

        $detail = $this->kendaraanModel->findByAgunan($agunanId);

        $kriteriaOptions = [];
        foreach (KriteriaSkorKendaraanModel::KELOMPOK as $kelompok => $label) {
            $kriteriaOptions[$kelompok] = $this->kriteriaSkorModel->getAktifByKelompok($kelompok);
        }

        return view('analis/agunan/detail_kendaraan', [
            'page_title'    => 'Detail Agunan — Kendaraan',
            'page_subtitle' => 'No. Aplikasi: ' . ($pengajuan['no_aplikasi'] ?? '—'),
            'agunan'        => $agunan,
            'pengajuan'     => $pengajuan,
            'detail'        => $detail,
            'batj'          => $this->batjModel->findByAgunan($agunanId),
            'dokumens'      => $this->dokumenKendaraanModel->getByAgunan($agunanId),
            'param'         => $this->parameterModel->allAsKeyValue(),
            // Data Pembanding & Scoring (referensi kreda, tambahan)
            'kriteriaOptions' => $kriteriaOptions,
            'maxTotalSkor'    => $this->kendaraanModel->maxTotalSkorPembanding(),
            'pembandings'     => $detail ? $this->pembandingKendaraanModel->getByDetail((int) $detail['id']) : [],
        ]);
    }

    public function kendaraanStore(string $hash)
    {
        $agunanId = hid_decode($hash);
        $agunan   = $this->agunanModel->find($agunanId);
        if ($agunan === null) {
            return redirect()->to('/analis/antrian')->with('error', 'Agunan tidak ditemukan.');
        }

        $pengajuan = $this->getPengajuanOrFail((int) $agunan['pengajuan_id']);
        if (! $pengajuan) {
            return redirect()->to('/analis/antrian')->with('error', 'Akses ditolak.');
        }

        $input   = $this->request->getPost();
        $plafond = (int) ($pengajuan['plafond_diajukan'] ?? 0);

        $ltvMax       = (float) $this->parameterModel->getValue('ltv_max', '80');
        $usiaMaxMobil = (int) $this->parameterModel->getValue('usia_max_mobil', '15');
        $usiaMaxMotor = (int) $this->parameterModel->getValue('usia_max_motor', '8');

        // Penyesuaian kondisi (server-side, dari peta §8) → override input.
        $penyesuaian = $this->kendaraanModel->hitungPenyesuaian($input);
        $input       = array_merge($input, [
            'adj_body'          => $penyesuaian['adj_body'],
            'adj_mesin'         => $penyesuaian['adj_mesin'],
            'adj_ban'           => $penyesuaian['adj_ban'],
            'adj_dokumen'       => $penyesuaian['adj_dokumen'],
            'total_penyesuaian' => $penyesuaian['total_penyesuaian'],
        ]);

        $kalkulasi = $this->kendaraanModel->kalkulasiTaksasi($input, $plafond);

        $jenis           = (string) ($input['jenis'] ?? '');
        $tahunPembuatan  = (int) ($input['tahun_pembuatan'] ?? 0);
        $tahunJatuhTempo = (int) ($input['tahun_jatuh_tempo'] ?? 0);
        $elig            = $this->kendaraanModel->cekEligibilitas($jenis, $tahunPembuatan, $tahunJatuhTempo, $usiaMaxMobil, $usiaMaxMotor);
        $statusLegal     = $this->kendaraanModel->cekStatusLegal($input);
        $statusAgunan    = $this->kendaraanModel->tentukanStatusAgunan([
            'eligible'          => $elig['eligible'],
            'status_legal'      => $statusLegal,
            'total_penyesuaian' => $penyesuaian['total_penyesuaian'],
            'dokumen_knockout'  => $penyesuaian['dokumen_knockout'],
            'nilai_taksasi'     => $kalkulasi['nilai_taksasi'],
            'maks_plafond'      => $kalkulasi['maks_plafond'],
            'plafond'           => $plafond,
            'rasio_ltv'         => $kalkulasi['rasio_ltv'],
            'ltv_max'           => $ltvMax,
        ]);

        $d = function (string $k) use ($input): ?string {
            $v = $input[$k] ?? null;
            return ($v === '' || $v === null) ? null : (string) $v;
        };
        $n = fn (string $k): int => (int) ($input[$k] ?? 0);
        $f = fn (string $k): float => (float) ($input[$k] ?? 0);

        $detailData = [
            'agunan_id'           => $agunanId,
            'jenis'               => $d('jenis'),
            'merk'                => $d('merk'),
            'tipe'                => $d('tipe'),
            'varian'              => $d('varian'),
            'tahun_pembuatan'     => $tahunPembuatan ?: null,
            'warna'               => $d('warna'),
            'no_polisi'           => $d('no_polisi'),
            'no_rangka'           => $d('no_rangka'),
            'no_mesin'            => $d('no_mesin'),
            'transmisi'           => $d('transmisi'),
            'bahan_bakar'         => $d('bahan_bakar'),
            'kilometer'           => $n('kilometer'),
            'tahun_jatuh_tempo'   => $tahunJatuhTempo ?: null,
            'usia_jatuh_tempo'    => $elig['usia'],
            'eligible'            => $elig['eligible'] ? 1 : 0,
            'nama_pemilik_bpkb'   => $d('nama_pemilik_bpkb'),
            'nik_pemilik'         => $d('nik_pemilik'),
            'hubungan_debitur'    => $d('hubungan_debitur'),
            'alamat_pemilik'      => $d('alamat_pemilik'),
            'kondisi_body'        => $d('kondisi_body'),
            'kondisi_mesin'       => $d('kondisi_mesin'),
            'kondisi_ban'         => $d('kondisi_ban'),
            'kondisi_interior'    => $d('kondisi_interior'),
            'kondisi_dokumen'     => $d('kondisi_dokumen'),
            'catatan_survey'      => $d('catatan_survey'),
            'status_leasing'      => $d('status_leasing'),
            'status_blokir'       => $d('status_blokir'),
            'cek_fisik_rangka'    => $d('cek_fisik_rangka'),
            'cek_fisik_mesin'     => $d('cek_fisik_mesin'),
            'keaslian_bpkb'       => $d('keaslian_bpkb'),
            'nama_sesuai_debitur' => $d('nama_sesuai_debitur'),
            'status_legal'        => $statusLegal,
            'sumber_harga'        => $d('sumber_harga'),
            'harga_referensi'     => $n('harga_referensi'),
            'adj_body'            => $penyesuaian['adj_body'],
            'adj_mesin'           => $penyesuaian['adj_mesin'],
            'adj_ban'             => $penyesuaian['adj_ban'],
            'adj_dokumen'         => $penyesuaian['adj_dokumen'],
            'total_penyesuaian'   => $penyesuaian['total_penyesuaian'],
            'nilai_pasar'         => $kalkulasi['nilai_pasar'],
            'haircut'             => $f('haircut'),
            'persen_likuidasi'    => $kalkulasi['persen_likuidasi'],
            'nilai_likuidasi'     => $kalkulasi['nilai_likuidasi'],
            'nilai_taksasi'       => $kalkulasi['nilai_taksasi'],
            'maks_plafond'        => $kalkulasi['maks_plafond'],
            'rasio_ltv'           => $kalkulasi['rasio_ltv'],
            'status_agunan'       => $statusAgunan,
            'no_sertifikat_fidusia' => $d('no_sertifikat_fidusia'),
            'tgl_fidusia'         => $d('tgl_fidusia'),
            'polis_asuransi'      => $d('polis_asuransi'),
            'jenis_asuransi'      => $d('jenis_asuransi'),
            'tgl_akhir_polis'     => $d('tgl_akhir_polis'),
            'nama_penilai'        => $d('nama_penilai'),
            'tanggal_survey'      => $d('tanggal_survey'),
        ];

        $existing = $this->kendaraanModel->findByAgunan($agunanId);
        if ($existing) {
            $this->kendaraanModel->update($existing['id'], $detailData);
            $detailId = (int) $existing['id'];
            audit_log('detail_agunan_kendaraan', $detailId, 'update', $existing, $detailData);
        } else {
            $this->kendaraanModel->insert($detailData);
            $detailId = (int) $this->kendaraanModel->getInsertID();
            audit_log('detail_agunan_kendaraan', $detailId, 'create', null, $detailData);
        }

        $this->agunanModel->update($agunanId, ['nilai_taksasi' => $kalkulasi['nilai_taksasi']]);

        // ══════════════════════════════════════════════════════════
        // Data Pembanding & Scoring (referensi kreda) — TAMBAHAN. Tidak ada baris di blok ini
        // yang menyentuh nilai_pasar/nilai_taksasi/maks_plafond/rasio_ltv/status_agunan atau
        // agunan.nilai_taksasi — itu semua sudah selesai ditulis oleh kode di atas.
        // ══════════════════════════════════════════════════════════

        // Foto Objek Penilaian (opsional, pertahankan file lama bila tidak upload baru).
        $fotoObjekPath = $existing['foto_objek_path'] ?? null;
        $fileObjek = $this->request->getFile('foto_objek');
        if ($fileObjek && $fileObjek->isValid() && ! $fileObjek->hasMoved()
            && in_array(strtolower((string) $fileObjek->getExtension()), ['jpg', 'jpeg', 'png'], true)
            && $fileObjek->getSizeByUnit('kb') <= 5120) {
            $dirObjek = WRITEPATH . 'uploads/agunan/' . $agunanId . '/objek-kendaraan';
            if (! is_dir($dirObjek)) {
                mkdir($dirObjek, 0775, true);
            }
            $newNameObjek = $fileObjek->getRandomName();
            $fileObjek->move($dirObjek, $newNameObjek);
            if (! empty($fotoObjekPath) && is_file(WRITEPATH . $fotoObjekPath)) {
                @unlink(WRITEPATH . $fotoObjekPath);
            }
            $fotoObjekPath = 'uploads/agunan/' . $agunanId . '/objek-kendaraan/' . $newNameObjek;
        }

        // Pembanding 2 baris — hapus lalu insert ulang (pola sama dgn pembanding tanah di atas).
        $fotoLamaPembanding = [];
        foreach ($this->pembandingKendaraanModel->getByDetail($detailId) as $old) {
            if (! empty($old['foto_path'])) {
                $fotoLamaPembanding[(int) $old['urutan']] = $old['foto_path'];
            }
        }
        $this->pembandingKendaraanModel->where('detail_agunan_kendaraan_id', $detailId)->delete();

        $pembandingRaw  = $this->request->getPost('pembanding') ?? [];
        $pembandingRows = [];
        foreach ([1, 2] as $urutan) {
            $p = $pembandingRaw[$urutan] ?? [];

            $fotoPath = $fotoLamaPembanding[$urutan] ?? null;
            $file     = $this->request->getFile("pembanding.$urutan.foto");
            if ($file && $file->isValid() && ! $file->hasMoved()
                && in_array(strtolower((string) $file->getExtension()), ['jpg', 'jpeg', 'png'], true)
                && $file->getSizeByUnit('kb') <= 5120) {
                $dirPembanding = WRITEPATH . 'uploads/agunan/' . $agunanId . '/pembanding-kendaraan';
                if (! is_dir($dirPembanding)) {
                    mkdir($dirPembanding, 0775, true);
                }
                $newName = $file->getRandomName();
                $file->move($dirPembanding, $newName);
                if (! empty($fotoLamaPembanding[$urutan]) && is_file(WRITEPATH . $fotoLamaPembanding[$urutan])) {
                    @unlink(WRITEPATH . $fotoLamaPembanding[$urutan]);
                }
                $fotoPath = 'uploads/agunan/' . $agunanId . '/pembanding-kendaraan/' . $newName;
            }

            $hargaPenawaran = (int) ($p['harga_penawaran'] ?? 0);
            $diskonPersen   = (float) ($p['diskon_persen'] ?? 15);

            $pembandingRows[$urutan] = [
                'urutan'            => $urutan,
                'merk'              => $p['merk'] ?? null,
                'model'             => $p['model'] ?? null,
                'tahun'             => ! empty($p['tahun']) ? (int) $p['tahun'] : null,
                'umur_kendaraan'    => $p['umur_kendaraan'] ?? null,
                'jarak_tempuh'      => $p['jarak_tempuh'] ?? null,
                'kondisi_body'      => $p['kondisi_body'] ?? null,
                'service_kendaraan' => $p['service_kendaraan'] ?? null,
                'sumber_informasi'  => $p['sumber_informasi'] ?? null,
                'harga_penawaran'   => $hargaPenawaran,
                'diskon_persen'     => $diskonPersen,
                'harga_taksasi'     => $this->pembandingKendaraanModel->hitungTaksasi($hargaPenawaran, $diskonPersen),
                'foto_path'         => $fotoPath,
            ];
        }
        $rataRata = $this->pembandingKendaraanModel->hitungRataRata($pembandingRows);

        // Skor 7 kriteria + valuasi CEV (server-side, tidak percaya input klien).
        $skorPembanding = $this->kendaraanModel->hitungSkorPembanding($input);
        $cef            = max(0.0, min(1.0, (float) ($input['cash_equivalent_factor'] ?? 0.5)));
        $valuasiCev     = $this->kendaraanModel->hitungValuasiCev($rataRata['rata_taksasi'], (float) $skorPembanding['persentase_skor'], $cef);

        $scoringData = array_merge($skorPembanding, $valuasiCev, [
            'kriteria_status_bpkb'       => $d('kriteria_status_bpkb'),
            'kriteria_jarak_tempuh'      => $d('kriteria_jarak_tempuh'),
            'kriteria_kondisi_body'      => $d('kriteria_kondisi_body'),
            'kriteria_service_kendaraan' => $d('kriteria_service_kendaraan'),
            'kriteria_umur_kendaraan'    => $d('kriteria_umur_kendaraan'),
            'kriteria_asal_merek'        => $d('kriteria_asal_merek'),
            'kriteria_marketability'     => $d('kriteria_marketability'),
            'catatan_survey_scoring'     => $d('catatan_survey_scoring'),
            'harga_kendaraan_objek'           => $n('harga_kendaraan_objek'),
            'total_nilai_indikasi_pasar_awal' => $rataRata['rata_taksasi'],
            'cash_equivalent_factor'          => $cef,
            'objek_umur_kendaraan'    => $d('kriteria_umur_kendaraan'),
            'objek_jarak_tempuh'      => $d('kriteria_jarak_tempuh'),
            'objek_kondisi_body'      => $d('kriteria_kondisi_body'),
            'objek_service_kendaraan' => $d('kriteria_service_kendaraan'),
            'objek_sumber_informasi'  => $d('objek_sumber_informasi'),
            'foto_objek_path'         => $fotoObjekPath,
        ]);
        // Panggilan update terpisah, hanya berisi kolom-kolom baru — Model::update() hanya
        // menulis key yang ada di $scoringData, jadi nilai_pasar/nilai_taksasi/maks_plafond/
        // rasio_ltv/status_agunan (ditulis oleh update di atas) tidak tersentuh.
        $this->kendaraanModel->update($detailId, $scoringData);
        audit_log('detail_agunan_kendaraan', $detailId, 'update_scoring', null, $scoringData);

        foreach ($pembandingRows as $row) {
            $row['detail_agunan_kendaraan_id'] = $detailId;
            $this->pembandingKendaraanModel->insert($row);
        }

        // Berita Acara Taksasi (BATJ) — reuse berita_acara_taksasi, keyed agunan_id.
        $batjRaw = $this->request->getPost('batj') ?? [];
        if (array_filter($batjRaw, static fn ($v) => $v !== '' && $v !== null)) {
            $batjData = [
                'agunan_id'              => $agunanId,
                'tanggal_ba'             => ! empty($batjRaw['tanggal_ba']) ? $batjRaw['tanggal_ba'] : null,
                'pelaksana_analis'       => $batjRaw['pelaksana_analis'] ?? null,
                'kepala_unit'            => $batjRaw['kepala_unit'] ?? null,
                'pendamping'             => $batjRaw['pendamping'] ?? null,
                'hubungan_pemilik'       => $batjRaw['hubungan_pemilik'] ?? null,
                'tujuan_fasilitas'       => $batjRaw['tujuan_fasilitas'] ?? null,
                'no_surat_permohonan'    => $batjRaw['no_surat_permohonan'] ?? null,
                'tgl_surat'              => ! empty($batjRaw['tgl_surat']) ? $batjRaw['tgl_surat'] : null,
                'asumsi_syarat'          => $batjRaw['asumsi_syarat'] ?? null,
                'kesimpulan_rekomendasi' => $batjRaw['kesimpulan_rekomendasi'] ?? null,
            ];
            $batjExisting = $this->batjModel->findByAgunan($agunanId);
            if ($batjExisting) {
                $this->batjModel->update($batjExisting['id'], $batjData);
            } else {
                $this->batjModel->insert($batjData);
            }
        }

        return redirect()->to('/analis/agunan/kendaraan/' . hid_encode($agunanId))
            ->with('success', 'Detail agunan kendaraan berhasil disimpan.');
    }

    public function kendaraanUpload(string $hash)
    {
        $agunanId = hid_decode($hash);
        $agunan   = $this->agunanModel->find($agunanId);
        if ($agunan === null) {
            return redirect()->to('/analis/antrian')->with('error', 'Agunan tidak ditemukan.');
        }

        $pengajuan = $this->getPengajuanOrFail((int) $agunan['pengajuan_id']);
        if (! $pengajuan) {
            return redirect()->to('/analis/antrian')->with('error', 'Akses ditolak.');
        }

        $rules = [
            'jenis' => 'required|max_length[40]',
            'file'  => 'uploaded[file]|max_size[file,5120]|ext_in[file,jpg,jpeg,png,pdf]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('file');
        if (! $file->isValid()) {
            return redirect()->back()->with('error', 'File tidak valid.');
        }

        $targetDir = WRITEPATH . 'uploads/agunan/' . $agunanId;
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $newName = $file->getRandomName();
        $file->move($targetDir, $newName);

        $this->dokumenKendaraanModel->insert([
            'agunan_id'   => $agunanId,
            'jenis'       => $this->request->getPost('jenis'),
            'file_name'   => $file->getClientName(),
            'file_path'   => 'uploads/agunan/' . $agunanId . '/' . $newName,
            'mime_type'   => $file->getClientMimeType(),
            'file_size'   => $file->getSize(),
            'uploaded_by' => session('user_id'),
        ]);
        audit_log('dokumen_agunan_kendaraan', $this->dokumenKendaraanModel->getInsertID(), 'create', null, ['agunan_id' => $agunanId, 'file_name' => $file->getClientName()]);

        return redirect()->to('/analis/agunan/kendaraan/' . hid_encode($agunanId) . '#dokumen')
            ->with('success', 'Dokumen berhasil diupload.');
    }

    public function kendaraanDokumen(string $hash)
    {
        $dokId = hid_decode($hash);
        $dok   = $this->dokumenKendaraanModel->find($dokId);
        if ($dok === null) {
            return redirect()->back()->with('error', 'Dokumen tidak ditemukan.');
        }

        $agunan = $this->agunanModel->find((int) $dok['agunan_id']);
        if ($agunan === null || ! $this->getPengajuanOrFail((int) $agunan['pengajuan_id'], false)) {
            return redirect()->to('/analis/antrian')->with('error', 'Akses ditolak.');
        }

        $filePath = WRITEPATH . $dok['file_path'];
        if (! is_file($filePath)) {
            return redirect()->back()->with('error', 'File tidak ada di server.');
        }

        return $this->response->download($filePath, null)->setFileName($dok['file_name']);
    }

    public function pembandingFoto(string $hash)
    {
        $pembandingId = hid_decode($hash);
        $pembanding   = $this->pembandingModel->find($pembandingId);
        if ($pembanding === null || empty($pembanding['foto_path'])) {
            return $this->response->setStatusCode(404, 'Foto tidak ditemukan.');
        }

        $detail = $this->detailModel->find((int) $pembanding['detail_agunan_id']);
        $agunan = $detail ? $this->agunanModel->find((int) $detail['agunan_id']) : null;
        if ($agunan === null || ! $this->getPengajuanOrFail((int) $agunan['pengajuan_id'], false)) {
            return $this->response->setStatusCode(403, 'Akses ditolak.');
        }

        $filePath = WRITEPATH . $pembanding['foto_path'];
        if (! is_file($filePath)) {
            return $this->response->setStatusCode(404, 'File tidak ada di server.');
        }

        return $this->response
            ->setHeader('Content-Type', mime_content_type($filePath))
            ->setBody(file_get_contents($filePath));
    }

    public function pembandingKendaraanFoto(string $hash)
    {
        $pembandingId = hid_decode($hash);
        $pembanding   = $this->pembandingKendaraanModel->find($pembandingId);
        if ($pembanding === null || empty($pembanding['foto_path'])) {
            return $this->response->setStatusCode(404, 'Foto tidak ditemukan.');
        }

        $detail = $this->kendaraanModel->find((int) $pembanding['detail_agunan_kendaraan_id']);
        $agunan = $detail ? $this->agunanModel->find((int) $detail['agunan_id']) : null;
        if ($agunan === null || ! $this->getPengajuanOrFail((int) $agunan['pengajuan_id'], false)) {
            return $this->response->setStatusCode(403, 'Akses ditolak.');
        }

        $filePath = WRITEPATH . $pembanding['foto_path'];
        if (! is_file($filePath)) {
            return $this->response->setStatusCode(404, 'File tidak ada di server.');
        }

        return $this->response
            ->setHeader('Content-Type', mime_content_type($filePath))
            ->setBody(file_get_contents($filePath));
    }

    public function objekKendaraanFoto(string $hash)
    {
        $detailId = hid_decode($hash);
        $detail   = $this->kendaraanModel->find($detailId);
        if ($detail === null || empty($detail['foto_objek_path'])) {
            return $this->response->setStatusCode(404, 'Foto tidak ditemukan.');
        }

        $agunan = $this->agunanModel->find((int) $detail['agunan_id']);
        if ($agunan === null || ! $this->getPengajuanOrFail((int) $agunan['pengajuan_id'], false)) {
            return $this->response->setStatusCode(403, 'Akses ditolak.');
        }

        $filePath = WRITEPATH . $detail['foto_objek_path'];
        if (! is_file($filePath)) {
            return $this->response->setStatusCode(404, 'File tidak ada di server.');
        }

        return $this->response
            ->setHeader('Content-Type', mime_content_type($filePath))
            ->setBody(file_get_contents($filePath));
    }

    public function kendaraanDokumenDelete(string $hash)
    {
        $dokId = hid_decode($hash);
        $dok   = $this->dokumenKendaraanModel->find($dokId);
        if ($dok === null) {
            return redirect()->to('/analis/antrian')->with('error', 'Dokumen tidak ditemukan.');
        }

        $agunan = $this->agunanModel->find((int) $dok['agunan_id']);
        if ($agunan === null || ! $this->getPengajuanOrFail((int) $agunan['pengajuan_id'])) {
            return redirect()->to('/analis/antrian')->with('error', 'Akses ditolak.');
        }

        $fullPath = WRITEPATH . $dok['file_path'];
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
        $this->dokumenKendaraanModel->delete($dokId);
        audit_log('dokumen_agunan_kendaraan', $dokId, 'delete', $dok, null);

        return redirect()->to('/analis/agunan/kendaraan/' . hid_encode((int) $dok['agunan_id']) . '#dokumen')
            ->with('success', 'Dokumen dihapus.');
    }

    public function delete(string $hash)
    {
        $agunanId = hid_decode($hash);
        $agunan   = $this->agunanModel->find($agunanId);
        if ($agunan === null) {
            return redirect()->to('/analis/antrian')->with('error', 'Agunan tidak ditemukan.');
        }

        $pengajuanId = (int) $agunan['pengajuan_id'];

        $detail = $this->detailModel->findByAgunan($agunanId);
        if ($detail) {
            $this->sertifikatModel->where('detail_agunan_id', $detail['id'])->delete();
            $this->pbgModel->where('detail_agunan_id', $detail['id'])->delete();
            $this->pembandingModel->where('detail_agunan_id', $detail['id'])->delete();
            $this->detailModel->delete($detail['id']);
        }
        $this->bangunanModel->where('agunan_id', $agunanId)->delete();
        $this->batjModel->where('agunan_id', $agunanId)->delete();

        // Cleanup agunan kendaraan + berkas fisik.
        $detailKendaraan = $this->kendaraanModel->findByAgunan($agunanId);
        if ($detailKendaraan) {
            foreach ($this->pembandingKendaraanModel->getByDetail((int) $detailKendaraan['id']) as $p) {
                if (! empty($p['foto_path']) && is_file(WRITEPATH . $p['foto_path'])) {
                    @unlink(WRITEPATH . $p['foto_path']);
                }
            }
            $this->pembandingKendaraanModel->where('detail_agunan_kendaraan_id', $detailKendaraan['id'])->delete();
            if (! empty($detailKendaraan['foto_objek_path']) && is_file(WRITEPATH . $detailKendaraan['foto_objek_path'])) {
                @unlink(WRITEPATH . $detailKendaraan['foto_objek_path']);
            }
        }
        $this->kendaraanModel->where('agunan_id', $agunanId)->delete();
        foreach ($this->dokumenKendaraanModel->getByAgunan($agunanId) as $dok) {
            $fullPath = WRITEPATH . $dok['file_path'];
            if (is_file($fullPath)) {
                @unlink($fullPath);
            }
        }
        $this->dokumenKendaraanModel->where('agunan_id', $agunanId)->delete();

        $this->agunanModel->delete($agunanId);
        audit_log('agunan', $agunanId, 'delete', $agunan, null);

        return redirect()->to('/analis/agunan/' . hid_encode($pengajuanId))->with('success', 'Agunan dihapus.');
    }

    public function batj(string $hash)
    {
        $agunanId = hid_decode($hash);
        $agunan   = $this->agunanModel->find($agunanId);
        if ($agunan === null) {
            return redirect()->to('/analis/antrian')->with('error', 'Agunan tidak ditemukan.');
        }

        $pengajuan = $this->getPengajuanOrFail((int) $agunan['pengajuan_id'], false);
        if (! $pengajuan) {
            return redirect()->to('/analis/antrian')->with('error', 'Akses ditolak.');
        }

        if ($agunan['jenis_agunan'] === 'Kendaraan') {
            return view('analis/agunan/batj_print_kendaraan', [
                'agunan'    => $agunan,
                'pengajuan' => $pengajuan,
                'detail'    => $this->kendaraanModel->findByAgunan($agunanId),
                'batj'      => $this->batjModel->findByAgunan($agunanId),
            ]);
        }

        $detail      = $this->detailModel->findByAgunan($agunanId);
        $sertifikats = $detail ? $this->sertifikatModel->getByDetail($detail['id']) : [];
        $pbg         = $detail ? $this->pbgModel->findByDetail($detail['id']) : null;

        return view('analis/agunan/batj_print', [
            'agunan'         => $agunan,
            'pengajuan'      => $pengajuan,
            'detail'         => $detail,
            'sertifikats'    => $sertifikats,
            'pbg'            => $pbg,
            'detailBangunan' => $this->bangunanModel->findByAgunan($agunanId),
            'batj'           => $this->batjModel->findByAgunan($agunanId),
        ]);
    }

    private function getPengajuanOrFail(int $id, bool $forEdit = true): ?array
    {
        $pengajuan = $this->pengajuanModel->findFullDetail($id);
        if ($pengajuan === null) return null;

        $role = session('role');

        if ($role === 'pimpinan') {
            $viewable = ['UNDER_REVIEW', 'RETURN_TO_ANALYST', 'READY_TO_RECOMMEND', 'RECOMMENDED', 'APPROVED', 'REJECTED'];
            if (! in_array($pengajuan['status'], $viewable, true)) return null;
            if ((int) $pengajuan['cabang_id'] !== (int) session('cabang_id')) return null;
            return $pengajuan;
        }

        if ($role === 'sales') {
            $viewable = ['UNDER_REVIEW', 'RETURN_TO_ANALYST', 'READY_TO_RECOMMEND', 'RECOMMENDED', 'APPROVED', 'REJECTED'];
            if (! in_array($pengajuan['status'], $viewable, true)) return null;
            if ((int) $pengajuan['cabang_id'] !== (int) session('cabang_id')) return null;
            return $pengajuan;
        }

        $editable = ['UNDER_REVIEW', 'RETURN_TO_ANALYST', 'READY_TO_RECOMMEND'];
        $allowed  = $forEdit ? $editable : array_merge($editable, ['RECOMMENDED', 'APPROVED', 'REJECTED']);
        if (! in_array($pengajuan['status'], $allowed, true)) {
            return null;
        }

        $analisId = (int) session('user_id');
        if ($role !== 'admin') {
            if ((int) $pengajuan['cabang_id'] !== (int) session('cabang_id')) return null;
            if ($forEdit && (int) ($pengajuan['assigned_analis_id'] ?? 0) !== $analisId) return null;
        }

        return $pengajuan;
    }
}
