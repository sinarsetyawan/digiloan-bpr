<?php

namespace App\Controllers\Analis;

use App\Controllers\BaseController;
use App\Models\AnalisaKeuanganModel;
use App\Models\PengajuanModel;

class AnalisaKeuangan extends BaseController
{
    protected AnalisaKeuanganModel $model;
    protected PengajuanModel $pengajuanModel;

    public function __construct()
    {
        $this->model          = new AnalisaKeuanganModel();
        $this->pengajuanModel = new PengajuanModel();
    }

    public function index(string $hash)
    {
        $pengajuanId = hid_decode($hash);
        $pengajuan   = $this->getPengajuanOrFail($pengajuanId, false);
        if (! $pengajuan) {
            return redirect()->to('/analis/antrian')->with('error', 'Pengajuan tidak ditemukan atau tidak bisa diakses.');
        }

        $existing = $this->model->findByPengajuan($pengajuanId);

        return view('analis/analisa_keuangan/form', [
            'page_title'    => 'Lembar Analisa 1 — Keuangan',
            'page_subtitle' => 'No. Aplikasi: ' . ($pengajuan['no_aplikasi'] ?? '—') . ' | ' . ($pengajuan['debitur_nama'] ?? ''),
            'pengajuan'     => $pengajuan,
            'existing'      => $existing,
        ]);
    }

    public function store(string $hash)
    {
        $pengajuanId = hid_decode($hash);
        $pengajuan   = $this->getPengajuanOrFail($pengajuanId);
        if (! $pengajuan) {
            return redirect()->to('/analis/antrian')->with('error', 'Pengajuan tidak ditemukan atau tidak bisa diakses.');
        }

        $input     = $this->request->getPost();
        $kalkulasi = $this->model->kalkulasi($input);

        $data = array_merge($kalkulasi, [
            'pengajuan_id' => $pengajuanId,
            'analis_id'    => (int) session('user_id'),
        ]);

        $existing = $this->model->findByPengajuan($pengajuanId);
        if ($existing) {
            $this->model->update($existing['id'], $data);
            audit_log('analisa_keuangan', $existing['id'], 'update', $existing, $data);
        } else {
            $this->model->insert($data);
            audit_log('analisa_keuangan', $this->model->getInsertID(), 'create', null, $data);
        }

        return redirect()->to('/analis/antrian/view/' . hid_encode($pengajuanId))
            ->with('success', 'Lembar Analisa 1 (Keuangan) berhasil disimpan.');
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
