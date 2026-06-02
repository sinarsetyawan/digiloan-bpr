<?php

namespace App\Controllers\Sales;

use App\Controllers\BaseController;
use App\Models\DebiturHistoryModel;
use App\Models\PengajuanModel;
use App\Models\DebiturModel;
use App\Models\ProdukKreditModel;
use App\Models\CabangModel;
use App\Models\EmergencyContactModel;
use App\Models\DokumenUploadModel;
use App\Models\StatusHistoryModel;
use App\Models\MakModel;

class Prospek extends BaseController
{
    protected PengajuanModel $pengajuanModel;
    protected EmergencyContactModel $ecModel;
    protected DokumenUploadModel $dokumenModel;

    public function __construct()
    {
        $this->pengajuanModel = new PengajuanModel();
        $this->ecModel        = new EmergencyContactModel();
        $this->dokumenModel   = new DokumenUploadModel();
    }

    public function index(): string
    {
        $keyword  = $this->request->getGet('q');
        $status   = $this->request->getGet('status');
        $cabangId = session('role') !== 'admin' ? (int) session('cabang_id') : null;
        $rows     = $this->pengajuanModel->paginateWithDebitur($status, $keyword, 15, $cabangId);

        return view('sales/prospek/index', [
            'page_title'    => 'Prospek Pengajuan',
            'page_subtitle' => 'Pengajuan kredit yang sedang diproses',
            'rows'          => $rows,
            'pager'         => $this->pengajuanModel->pager,
            'keyword'       => $keyword,
            'statusFilter'  => $status,
        ]);
    }

    public function create(string $hash)
    {
        $debiturId = hid_decode($hash);
        $debitur   = (new DebiturModel())->find($debiturId);
        if ($debitur === null) {
            return redirect()->to('/sales/pipeline')->with('error', 'Debitur tidak ditemukan.');
        }

        return view('sales/prospek/form', [
            'page_title'  => 'Buat Pengajuan Kredit',
            'pengajuan'   => null,
            'debitur'     => $debitur,
            'emergency'   => null,
            'produks'     => (new ProdukKreditModel())->where('is_active', 1)->findAll(),
            'cabangs'     => (new CabangModel())->where('is_active', 1)->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'debitur_id'       => 'required|integer',
            'cabang_id'        => 'required|integer',
            'produk_kredit_id' => 'required|integer',
            'plafond_diajukan' => 'required|integer|greater_than[0]',
            'tenor_bulan'      => 'required|integer|greater_than[0]',
            'tujuan_kredit'    => 'required|in_list[Modal Usaha,Investasi]',
            'ec_nama'          => 'required|max_length[200]',
            'ec_no_hp'         => 'required|max_length[25]',
            'ec_hubungan'      => 'required|in_list[Keluarga,Rekan,Lainnya]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'debitur_id'       => (int) $this->request->getPost('debitur_id'),
            'cabang_id'        => (int) $this->request->getPost('cabang_id'),
            'produk_kredit_id' => (int) $this->request->getPost('produk_kredit_id'),
            'plafond_diajukan' => (int) $this->request->getPost('plafond_diajukan'),
            'tenor_bulan'      => (int) $this->request->getPost('tenor_bulan'),
            'tujuan_kredit'    => $this->request->getPost('tujuan_kredit'),
            'narasi_tujuan'    => $this->request->getPost('narasi_tujuan'),
            'status'           => 'DRAFT',
            'created_by'       => session('user_id'),
        ];

        $this->pengajuanModel->insert($data);
        $pengajuanId = $this->pengajuanModel->getInsertID();

        $this->ecModel->insert([
            'pengajuan_id' => $pengajuanId,
            'nama'         => $this->request->getPost('ec_nama'),
            'alamat'       => $this->request->getPost('ec_alamat'),
            'no_hp'        => $this->request->getPost('ec_no_hp'),
            'hubungan'     => $this->request->getPost('ec_hubungan'),
        ]);

        // Snapshot debitur dari form (versi lokal per pengajuan)
        $debiturMaster = (new DebiturModel())->find($data['debitur_id']);
        $debiturSnap   = array_merge(
            ['nik' => $debiturMaster['nik'] ?? null],
            $this->extractDebiturSnapshot()
        );
        (new DebiturHistoryModel())->saveSnapshot(
            $data['debitur_id'], $debiturSnap, 'pengajuan_snapshot',
            (int) session('user_id'), $pengajuanId
        );

        audit_log('pengajuan', $pengajuanId, 'create', null, $data);

        return redirect()->to('/sales/prospek/view/' . hid_encode($pengajuanId))
            ->with('success', 'Pengajuan dibuat (status DRAFT). Lengkapi dokumen lalu submit ke Analis.');
    }

    public function edit(string $hash)
    {
        $id        = hid_decode($hash);
        $pengajuan = $this->pengajuanModel->find($id);
        if ($pengajuan === null) {
            return redirect()->to('/sales/prospek')->with('error', 'Pengajuan tidak ditemukan.');
        }
        if (! in_array($pengajuan['status'], ['DRAFT', 'PROSPEK', 'NEED_REVISION'], true)) {
            return redirect()->to('/sales/prospek/view/' . hid_encode($id))->with('error', 'Pengajuan tidak bisa diedit di status saat ini.');
        }

        $debitur   = (new DebiturModel())->find($pengajuan['debitur_id']);
        $histModel = new DebiturHistoryModel();
        $debiturSnapshot = $histModel->getLatestForPengajuan($id)
            ?? $histModel->getSnapshotAt((int) $pengajuan['debitur_id'], $pengajuan['created_at'])
            ?? $debitur;

        return view('sales/prospek/form', [
            'page_title'       => 'Edit Pengajuan',
            'pengajuan'        => $pengajuan,
            'debitur'          => $debitur,
            'debitur_snapshot' => $debiturSnapshot,
            'emergency'        => $this->ecModel->where('pengajuan_id', $id)->first(),
            'produks'          => (new ProdukKreditModel())->where('is_active', 1)->findAll(),
            'cabangs'          => (new CabangModel())->where('is_active', 1)->findAll(),
        ]);
    }

    public function update(string $hash)
    {
        $id      = hid_decode($hash);
        $current = $this->pengajuanModel->find($id);
        if ($current === null) {
            return redirect()->to('/sales/prospek')->with('error', 'Pengajuan tidak ditemukan.');
        }
        if (! in_array($current['status'], ['DRAFT', 'PROSPEK', 'NEED_REVISION'], true)) {
            return redirect()->to('/sales/prospek/view/' . hid_encode($id))->with('error', 'Pengajuan tidak bisa diedit di status saat ini.');
        }

        $rules = [
            'cabang_id'        => 'required|integer',
            'produk_kredit_id' => 'required|integer',
            'plafond_diajukan' => 'required|integer|greater_than[0]',
            'tenor_bulan'      => 'required|integer|greater_than[0]',
            'tujuan_kredit'    => 'required|in_list[Modal Usaha,Investasi]',
            'ec_nama'          => 'required|max_length[200]',
            'ec_no_hp'         => 'required|max_length[25]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'cabang_id'        => (int) $this->request->getPost('cabang_id'),
            'produk_kredit_id' => (int) $this->request->getPost('produk_kredit_id'),
            'plafond_diajukan' => (int) $this->request->getPost('plafond_diajukan'),
            'tenor_bulan'      => (int) $this->request->getPost('tenor_bulan'),
            'tujuan_kredit'    => $this->request->getPost('tujuan_kredit'),
            'narasi_tujuan'    => $this->request->getPost('narasi_tujuan'),
        ];

        $this->pengajuanModel->update($id, $data);

        // Snapshot debitur baru untuk pengajuan ini
        $debiturMaster = (new DebiturModel())->find($current['debitur_id']);
        $debiturSnap   = array_merge(
            ['nik' => $debiturMaster['nik'] ?? null],
            $this->extractDebiturSnapshot()
        );
        (new DebiturHistoryModel())->saveSnapshot(
            (int) $current['debitur_id'], $debiturSnap, 'pengajuan_updated',
            (int) session('user_id'), $id
        );

        $ec = $this->ecModel->where('pengajuan_id', $id)->first();
        $ecData = [
            'nama'     => $this->request->getPost('ec_nama'),
            'alamat'   => $this->request->getPost('ec_alamat'),
            'no_hp'    => $this->request->getPost('ec_no_hp'),
            'hubungan' => $this->request->getPost('ec_hubungan'),
        ];
        if ($ec) {
            $this->ecModel->update($ec['id'], $ecData);
        } else {
            $this->ecModel->insert(array_merge(['pengajuan_id' => $id], $ecData));
        }

        audit_log('pengajuan', $id, 'update', $current, $data);

        return redirect()->to('/sales/prospek/view/' . hid_encode($id))->with('success', 'Pengajuan diperbarui.');
    }

    public function view(string $hash)
    {
        $id        = hid_decode($hash);
        $pengajuan = $this->pengajuanModel->findFullDetail($id);
        if ($pengajuan === null) {
            return redirect()->to('/sales/prospek')->with('error', 'Pengajuan tidak ditemukan.');
        }

        $history   = (new StatusHistoryModel())->getHistory($id);
        $histModel = new DebiturHistoryModel();
        $debiturSnapshot = $histModel->getLatestForPengajuan($id)
            ?? $histModel->getSnapshotAt((int) $pengajuan['debitur_id'], $pengajuan['created_at'])
            ?? ['nama_lengkap' => $pengajuan['debitur_nama'], 'nik' => $pengajuan['nik'], 'no_hp' => $pengajuan['debitur_hp']];
    
        $summary = (new MakModel())->buildSummary($id);

        return view('sales/prospek/view', [
            'page_title'       => 'Detail Pengajuan',
            'pengajuan'        => $pengajuan,
            'history'          => $history,
            'debitur_snapshot' => $debiturSnapshot,
            'summary'          => $summary,
        ]);
    }

    public function delete(string $hash)
    {
        $id      = hid_decode($hash);
        $current = $this->pengajuanModel->find($id);
        if ($current === null) return redirect()->to('/sales/prospek')->with('error', 'Pengajuan tidak ditemukan.');
        if (! in_array($current['status'], ['DRAFT', 'PROSPEK'], true)) {
            return redirect()->to('/sales/prospek')->with('error', 'Hanya pengajuan DRAFT/PROSPEK yang bisa dihapus.');
        }
        $this->pengajuanModel->delete($id);
        audit_log('pengajuan', $id, 'delete', $current, null);
        return redirect()->to('/sales/prospek')->with('success', 'Pengajuan dihapus.');
    }

    public function uploadDokumen(string $hash)
    {
        $id        = hid_decode($hash);
        $pengajuan = $this->pengajuanModel->find($id);
        if ($pengajuan === null) {
            return redirect()->to('/sales/prospek')->with('error', 'Pengajuan tidak ditemukan.');
        }

        $rules = [
            'jenis_dokumen' => 'required|in_list[ktp,kk,dokumen_usaha,dokumen_agunan,lainnya]',
            'file'          => 'uploaded[file]|max_size[file,5120]|ext_in[file,jpg,jpeg,png,pdf]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('file');
        if (! $file->isValid()) {
            return redirect()->back()->with('error', 'File tidak valid.');
        }

        $targetDir = WRITEPATH . 'uploads/dokumen/' . $id;
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }

        $newName = $file->getRandomName();
        $file->move($targetDir, $newName);

        $this->dokumenModel->insert([
            'pengajuan_id'  => $id,
            'jenis_dokumen' => $this->request->getPost('jenis_dokumen'),
            'file_name'     => $file->getClientName(),
            'file_path'     => 'uploads/dokumen/' . $id . '/' . $newName,
            'mime_type'     => $file->getClientMimeType(),
            'file_size'     => $file->getSize(),
            'uploaded_by'   => session('user_id'),
        ]);

        audit_log('dokumen_upload', $this->dokumenModel->getInsertID(), 'create', null, ['pengajuan_id' => $id, 'file_name' => $file->getClientName()]);

        return redirect()->to('/sales/prospek/view/' . hid_encode($id))->with('success', 'Dokumen berhasil diupload.');
    }

    public function dokumen(string $hash)
    {
        $id  = hid_decode($hash);
        $dok = $this->dokumenModel->find($id);
        if ($dok === null) {
            return redirect()->back()->with('error', 'Dokumen tidak ditemukan.');
        }
        $filePath = WRITEPATH . $dok['file_path'];
        if (! is_file($filePath)) {
            return redirect()->back()->with('error', 'File tidak ada di server.');
        }
        return $this->response->download($filePath, null)->setFileName($dok['file_name']);
    }

    public function dokumenDelete(string $hash)
    {
        $id  = hid_decode($hash);
        $dok = $this->dokumenModel->find($id);
        if ($dok === null) {
            return redirect()->back()->with('error', 'Dokumen tidak ditemukan.');
        }
        $pengajuanId = (int) $dok['pengajuan_id'];

        $filePath = WRITEPATH . $dok['file_path'];
        if (is_file($filePath)) {
            @unlink($filePath);
        }

        $this->dokumenModel->delete($id);
        audit_log('dokumen_upload', $id, 'delete', $dok, null);

        return redirect()->to('/sales/prospek/view/' . hid_encode($pengajuanId))->with('success', 'Dokumen dihapus.');
    }

    private function extractDebiturSnapshot(): array
    {
        $pasangan = [];
        foreach ($this->request->getPost('pasangan') ?? [] as $p) {
            if (empty($p['nama'])) continue;
            $pasangan[] = [
                'nama'          => $p['nama'],
                'nik_pasangan'  => $p['nik_pasangan'] ?? null,
                'no_hp'         => $p['no_hp'] ?? null,
                'tempat_lahir'  => $p['tempat_lahir'] ?? null,
                'tanggal_lahir' => ! empty($p['tanggal_lahir']) ? $p['tanggal_lahir'] : null,
                'alamat'        => $p['alamat'] ?? null,
            ];
        }

        return [
            'nama_lengkap'          => $this->request->getPost('nama_lengkap'),
            'alamat'                => $this->request->getPost('alamat'),
            'no_telp'               => $this->request->getPost('no_telp'),
            'no_hp'                 => $this->request->getPost('no_hp'),
            'jenis_kelamin'         => $this->request->getPost('jenis_kelamin'),
            'tempat_lahir'          => $this->request->getPost('tempat_lahir'),
            'tanggal_lahir'         => $this->request->getPost('tanggal_lahir'),
            'status_perkawinan'     => $this->request->getPost('status_perkawinan'),
            'pendidikan'            => $this->request->getPost('pendidikan'),
            'nama_ibu'              => $this->request->getPost('nama_ibu'),
            'status_tempat_tinggal' => $this->request->getPost('status_tempat_tinggal'),
            'pasangan'              => $pasangan,
        ];
    }

    public function submitToAnalis(string $hash)
    {
        $id        = hid_decode($hash);
        $pengajuan = $this->pengajuanModel->find($id);
        if ($pengajuan === null) {
            return redirect()->to('/sales/prospek')->with('error', 'Pengajuan tidak ditemukan.');
        }

        $wajib  = ['ktp', 'kk'];
        $upload = $this->dokumenModel->where('pengajuan_id', $id)->findAll();
        $jenis  = array_column($upload, 'jenis_dokumen');
        $missing = array_diff($wajib, $jenis);

        if (! empty($missing)) {
            return redirect()->to('/sales/prospek/view/' . hid_encode($id))
                ->with('error', 'Dokumen belum lengkap: ' . implode(', ', $missing));
        }

        if (empty($pengajuan['no_aplikasi'])) {
            $noAplikasi = $this->pengajuanModel->generateNoAplikasi((int) $pengajuan['cabang_id']);
            $this->pengajuanModel->update($id, [
                'no_aplikasi'  => $noAplikasi,
                'submitted_at' => date('Y-m-d H:i:s'),
            ]);
        }

        $currentStatus = $pengajuan['status'];

        if ($currentStatus === 'NEED_REVISION') {
            $ok     = transition_status($id, 'UNDER_REVIEW', 'Revisi Sales selesai, dikirim ulang ke Analis.');
            $target = 'UNDER_REVIEW';
        } else {
            if ($currentStatus === 'DRAFT') {
                transition_status($id, 'PROSPEK', 'Sales menyiapkan pengajuan.');
            }
            $ok     = transition_status($id, 'NEW_SUBMISSION', 'Disubmit Sales ke Analis.');
            $target = 'NEW_SUBMISSION';
        }

        if (! $ok) {
            return redirect()->to('/sales/prospek/view/' . hid_encode($id))
                ->with('error', 'Transisi status gagal. Status saat ini: ' . $currentStatus);
        }

        audit_log('pengajuan', $id, 'status', $pengajuan, ['status' => $target]);

        return redirect()->to('/sales/prospek/view/' . hid_encode($id))
            ->with('success', 'Pengajuan berhasil dikirim ke Analis Kredit.');
    }
}
