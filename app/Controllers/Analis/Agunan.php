<?php

namespace App\Controllers\Analis;

use App\Controllers\BaseController;
use App\Models\AgunanModel;
use App\Models\DetailAgunanTanahModel;
use App\Models\SertifikatAgunanModel;
use App\Models\PbgAgunanModel;
use App\Models\PembandingAgunanModel;
use App\Models\PengajuanModel;

class Agunan extends BaseController
{
    protected AgunanModel $agunanModel;
    protected DetailAgunanTanahModel $detailModel;
    protected SertifikatAgunanModel $sertifikatModel;
    protected PbgAgunanModel $pbgModel;
    protected PembandingAgunanModel $pembandingModel;
    protected PengajuanModel $pengajuanModel;

    public function __construct()
    {
        $this->agunanModel     = new AgunanModel();
        $this->detailModel     = new DetailAgunanTanahModel();
        $this->sertifikatModel = new SertifikatAgunanModel();
        $this->pbgModel        = new PbgAgunanModel();
        $this->pembandingModel = new PembandingAgunanModel();
        $this->pengajuanModel  = new PengajuanModel();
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

        $detail      = $this->detailModel->findByAgunan($agunanId);
        $sertifikats = $detail ? $this->sertifikatModel->getByDetail($detail['id']) : [];
        $pbg         = $detail ? $this->pbgModel->findByDetail($detail['id']) : null;
        $pembandings = $detail ? $this->pembandingModel->getByDetail($detail['id']) : [];

        return view('analis/agunan/detail_tanah', [
            'page_title'    => 'Detail Agunan — ' . esc($agunan['jenis_agunan']),
            'page_subtitle' => 'No. Aplikasi: ' . ($pengajuan['no_aplikasi'] ?? '—'),
            'agunan'        => $agunan,
            'pengajuan'     => $pengajuan,
            'detail'        => $detail,
            'sertifikats'   => $sertifikats,
            'pbg'           => $pbg,
            'pembandings'   => $pembandings,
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
        $pembandingRaw  = $this->request->getPost('pembanding') ?? [];
        $pembandingCalc = [];
        foreach (array_slice($pembandingRaw, 0, 2) as $p) {
            $pembandingCalc[] = $this->pembandingModel->hitungIndikasiM2($p, $tahunPenilaian);
        }
        $pembobotan = $this->pembandingModel->hitungPembobotan($pembandingCalc);
        if ($pembobotan['valid'] && $pembobotan['nilai_indikasi_tanah'] > 0) {
            $input['nilai_indikasi_tanah'] = $pembobotan['nilai_indikasi_tanah'];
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

        $detailData = [
            'agunan_id'               => $agunanId,
            'nama_penilai'            => $d('nama_penilai'),
            'tanggal_survey'          => $d('tanggal_survey'),
            'tanggal_pemeriksaan'     => $d('tanggal_pemeriksaan'),
            'nama_pemegang_hak'       => $d('nama_pemegang_hak'),
            'no_telp_pemegang_hak'    => $d('no_telp_pemegang_hak'),
            'no_sertifikat'           => $d('no_sertifikat'),
            'tanggal_sertifikat'      => $d('tanggal_sertifikat'),
            'jenis_dokumen'           => $d('jenis_dokumen'),
            'berlaku_sd'              => $d('berlaku_sd'),
            'hubungan_pemegang_hak'   => $d('hubungan_pemegang_hak'),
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

        $this->pembandingModel->where('detail_agunan_id', $detailId)->delete();
        foreach ($pembandingCalc as $idx => $p) {
            if (empty($p['nama_yang_dihubungi']) && empty($p['harga_penawaran'])) continue;
            $row = [
                'detail_agunan_id'        => $detailId,
                'urutan'                  => $idx + 1,
                'alamat'                  => $p['alamat'] ?? null,
                'jarak'                   => (float) ($p['jarak'] ?? 0),
                'nama_yang_dihubungi'     => $p['nama_yang_dihubungi'] ?? null,
                'no_telepon'              => $p['no_telepon'] ?? null,
                'luas_tanah'              => (float) ($p['luas_tanah'] ?? 0),
                'luas_bangunan'           => (float) ($p['luas_bangunan'] ?? 0),
                'jenis_sertifikat'        => $p['jenis_sertifikat'] ?? null,
                'harga_penawaran'         => (int) ($p['harga_penawaran'] ?? 0),
                'bentuk_tanah'            => $p['bentuk_tanah'] ?? null,
                'lebar_depan'             => (float) ($p['lebar_depan'] ?? 0),
                'lebar_jalan'             => (float) ($p['lebar_jalan'] ?? 0),
                'letak_tanah'             => $p['letak_tanah'] ?? null,
                'kontur_tanah'            => $p['kontur_tanah'] ?? null,
                'harga_bangunan_baru_m2'  => (int) ($p['harga_bangunan_baru_m2'] ?? 0),
                'tahun_renovasi'          => ! empty($p['tahun_renovasi']) ? (int) $p['tahun_renovasi'] : null,
                'discount'                => (float) ($p['discount'] ?? 0),
                'bobot'                   => (float) ($p['bobot'] ?? 0),
                'nilai_indikasi_tanah_m2' => (int) ($p['nilai_indikasi_tanah_m2'] ?? 0),
            ];
            foreach (PembandingAgunanModel::ADJ_FIELDS as $adj) {
                $row[$adj] = (float) ($p[$adj] ?? 0);
            }
            $this->pembandingModel->insert($row);
        }

        return redirect()->to('/analis/agunan/' . hid_encode((int) $agunan['pengajuan_id']))
            ->with('success', 'Detail agunan berhasil disimpan.');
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

        $this->agunanModel->delete($agunanId);
        audit_log('agunan', $agunanId, 'delete', $agunan, null);

        return redirect()->to('/analis/agunan/' . hid_encode($pengajuanId))->with('success', 'Agunan dihapus.');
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
