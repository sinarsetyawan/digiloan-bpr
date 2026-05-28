<?php

namespace App\Controllers\Analis;

use App\Controllers\BaseController;
use App\Models\PengajuanModel;
use App\Models\UserModel;

class Antrian extends BaseController
{
    protected PengajuanModel $pengajuanModel;

    public function __construct()
    {
        $this->pengajuanModel = new PengajuanModel();
    }

    public function index(): string
    {
        $tab     = $this->request->getGet('tab') ?? 'baru';
        $keyword = $this->request->getGet('q');
        $analisId = (int) session('user_id');

        $statusMap = [
            'baru'    => 'NEW_SUBMISSION',
            'proses'  => 'UNDER_REVIEW',
            'return'  => 'RETURN_TO_ANALYST',
            'selesai' => 'READY_TO_RECOMMEND',
        ];

        $status = $statusMap[$tab] ?? 'NEW_SUBMISSION';

        // Untuk tab proses/return/selesai: filter hanya milik analis ini
        $builder = $this->pengajuanModel
            ->select('s_pengajuan.*, s_debitur.nama_lengkap as debitur_nama, s_debitur.nik, s_debitur.no_hp as debitur_hp, s_master_cabang.kode_cabang, s_master_produk_kredit.nama as produk_nama, s_users.nama_lengkap as sales_nama')
            ->join('s_debitur', 's_debitur.id = s_pengajuan.debitur_id', 'left')
            ->join('s_master_cabang', 's_master_cabang.id = s_pengajuan.cabang_id', 'left')
            ->join('s_master_produk_kredit', 's_master_produk_kredit.id = s_pengajuan.produk_kredit_id', 'left')
            ->join('s_users', 's_users.id = s_pengajuan.created_by', 'left')
            ->where('s_pengajuan.status', $status);

        if (in_array($tab, ['proses', 'return', 'selesai'], true)) {
            $builder->where('s_pengajuan.assigned_analis_id', $analisId);
        }

        if (! empty($keyword)) {
            $builder->groupStart()
                    ->like('s_pengajuan.no_aplikasi', $keyword)
                    ->orLike('s_debitur.nama_lengkap', $keyword)
                    ->orLike('s_debitur.nik', $keyword)
                    ->groupEnd();
        }

        $rows = $builder->orderBy('s_pengajuan.submitted_at', 'ASC')->paginate(15);

        // Hitung badge masing-masing tab
        $counts = [];
        foreach ($statusMap as $key => $st) {
            $q = $this->pengajuanModel->where('status', $st);
            if (in_array($key, ['proses', 'return', 'selesai'], true)) {
                $q->where('assigned_analis_id', $analisId);
            }
            $counts[$key] = $q->countAllResults();
        }

        return view('analis/antrian/index', [
            'page_title'    => 'Antrian Analisa',
            'page_subtitle' => 'Daftar pengajuan masuk untuk dianalisa',
            'rows'          => $rows,
            'pager'         => $this->pengajuanModel->pager,
            'tab'           => $tab,
            'keyword'       => $keyword,
            'counts'        => $counts,
        ]);
    }

    public function ambil(int $id)
    {
        $pengajuan = $this->pengajuanModel->find($id);
        if ($pengajuan === null) {
            return redirect()->to('/analis/antrian')->with('error', 'Pengajuan tidak ditemukan.');
        }

        if (! in_array($pengajuan['status'], ['NEW_SUBMISSION', 'RETURN_TO_ANALYST'], true)) {
            return redirect()->to('/analis/antrian')->with('error', 'Pengajuan tidak bisa diambil di status saat ini.');
        }

        $analisId = (int) session('user_id');

        $this->pengajuanModel->update($id, ['assigned_analis_id' => $analisId]);
        $ok = transition_status($id, 'UNDER_REVIEW', 'Diambil oleh Analis: ' . session('nama_lengkap'));

        if (! $ok) {
            return redirect()->to('/analis/antrian')->with('error', 'Gagal mengubah status pengajuan.');
        }

        audit_log('s_pengajuan', $id, 'status', $pengajuan, ['status' => 'UNDER_REVIEW', 'assigned_analis_id' => $analisId]);

        return redirect()->to('/analis/antrian/view/' . $id)->with('success', 'Pengajuan berhasil diambil. Silakan lanjutkan analisa.');
    }

    public function returnToSales(int $id)
    {
        $pengajuan = $this->pengajuanModel->find($id);
        if ($pengajuan === null) {
            return redirect()->to('/analis/antrian')->with('error', 'Pengajuan tidak ditemukan.');
        }

        $catatan = trim((string) $this->request->getPost('catatan'));
        if (empty($catatan)) {
            return redirect()->to('/analis/antrian/view/' . $id)->with('error', 'Catatan wajib diisi saat return ke Sales.');
        }

        $ok = transition_status($id, 'NEED_REVISION', 'Return ke Sales — ' . $catatan);

        if (! $ok) {
            return redirect()->to('/analis/antrian/view/' . $id)->with('error', 'Gagal return pengajuan.');
        }

        audit_log('s_pengajuan', $id, 'status', $pengajuan, ['status' => 'NEED_REVISION', 'catatan' => $catatan]);

        return redirect()->to('/analis/antrian')->with('success', 'Pengajuan dikembalikan ke Sales untuk revisi.');
    }

    public function view(int $id): string
    {
        $pengajuan = $this->pengajuanModel->findFullDetail($id);
        if ($pengajuan === null) {
            return redirect()->to('/analis/antrian')->with('error', 'Pengajuan tidak ditemukan.');
        }

        $history = (new \App\Models\StatusHistoryModel())->getHistory($id);

        return view('analis/antrian/view', [
            'page_title' => 'Detail Pengajuan — Analis',
            'pengajuan'  => $pengajuan,
            'history'    => $history,
        ]);
    }
}
