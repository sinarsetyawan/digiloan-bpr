<?php

namespace App\Controllers\Pimpinan;

use App\Controllers\BaseController;
use App\Models\PengajuanModel;
use App\Models\UserModel;
use App\Models\MakModel;
use App\Models\KeputusanPimpinanModel;

class Antrian extends BaseController
{
    protected PengajuanModel $pengajuanModel;
    protected KeputusanPimpinanModel $keputusanModel;
    protected MakModel $makModel;

    public function __construct()
    {
        $this->pengajuanModel = new PengajuanModel();
        $this->keputusanModel = new KeputusanPimpinanModel();
        $this->makModel       = new MakModel();
    }

    public function index(): string
    {
        $tab        = $this->request->getGet('tab') ?? 'pending';
        $keyword    = $this->request->getGet('q');
        $pimpinanId = (int) session('user_id');
        $role       = session('role');
        $cabangId   = (int) session('cabang_id');

        // 'approved' = sudah diteruskan Pimpinan (masih berjalan di Kantor Pusat) atau final APPROVED
        $statusMap = [
            'pending'  => 'RECOMMENDED',
            'approved' => array_merge(ho_status_list(), ['APPROVED']),
            'rejected' => 'REJECTED',
            'returned' => 'RETURN_TO_ANALYST',
        ];

        $status = $statusMap[$tab] ?? 'RECOMMENDED';

        $builder = $this->pengajuanModel
            ->select('pengajuan.*, debitur.nama_lengkap as debitur_nama, debitur.nik, master_cabang.kode_cabang, master_produk_kredit.nama as produk_nama, mak.plafond_direkomendasikan, mak.submitted_at as mak_submitted, ua.nama_lengkap as analis_nama')
            ->join('debitur', 'debitur.id = pengajuan.debitur_id', 'left')
            ->join('master_cabang', 'master_cabang.id = pengajuan.cabang_id', 'left')
            ->join('master_produk_kredit', 'master_produk_kredit.id = pengajuan.produk_kredit_id', 'left')
            ->join('mak', 'mak.pengajuan_id = pengajuan.id', 'left')
            ->join('users ua', 'ua.id = pengajuan.assigned_analis_id', 'left');

        if (is_array($status)) {
            $builder->whereIn('pengajuan.status', $status);
        } else {
            $builder->where('pengajuan.status', $status);
        }

        if ($role !== 'admin') {
            $builder->where('pengajuan.cabang_id', $cabangId);
        }

        if (in_array($tab, ['approved', 'rejected', 'returned'], true) && $role !== 'admin') {
            $builder->where('pengajuan.assigned_pimpinan_id', $pimpinanId);
        }

        if (! empty($keyword)) {
            $builder->groupStart()
                    ->like('pengajuan.no_aplikasi', $keyword)
                    ->orLike('debitur.nama_lengkap', $keyword)
                    ->orLike('debitur.nik', $keyword)
                    ->groupEnd();
        }

        $rows = $builder->orderBy('mak.submitted_at', 'ASC')->paginate(15);

        $counts = [];
        foreach ($statusMap as $key => $st) {
            $q = is_array($st)
                ? $this->pengajuanModel->whereIn('status', $st)
                : $this->pengajuanModel->where('status', $st);
            if ($role !== 'admin') {
                $q->where('cabang_id', $cabangId);
            }
            if (in_array($key, ['approved', 'rejected', 'returned'], true) && $role !== 'admin') {
                $q->where('assigned_pimpinan_id', $pimpinanId);
            }
            $counts[$key] = $q->countAllResults();
        }

        return view('pimpinan/antrian/index', [
            'page_title'    => 'Antrian Approval',
            'page_subtitle' => 'Pengajuan yang menunggu keputusan Pimpinan',
            'rows'          => $rows,
            'pager'         => $this->pengajuanModel->pager,
            'tab'           => $tab,
            'keyword'       => $keyword,
            'counts'        => $counts,
        ]);
    }

    public function view(string $hash)
    {
        $id        = hid_decode($hash);
        $pengajuan = $this->pengajuanModel->findFullDetail($id);
        if ($pengajuan === null) {
            return redirect()->to('/pimpinan/antrian')->with('error', 'Pengajuan tidak ditemukan.');
        }

        if (! $this->dalamCabang($pengajuan)) {
            return redirect()->to('/pimpinan/antrian')->with('error', 'Pengajuan berada di luar cabang Anda.');
        }

        $allowedStatus = ['RECOMMENDED', 'APPROVED', 'REJECTED', 'RETURN_TO_ANALYST'];
        if (! in_array($pengajuan['status'], $allowedStatus, true)) {
            return redirect()->to('/pimpinan/antrian')->with('error', 'Pengajuan belum sampai tahap Pimpinan.');
        }

        $summary          = $this->makModel->buildSummary($id);
        $history          = (new \App\Models\StatusHistoryModel())->getHistory($id);
        $keputusanHistory = $this->keputusanModel->historyByPengajuan($id);

        $user      = (new UserModel())->find(session('user_id'));
        $pinExists = ! empty($user['pin']);

        $histModel = new \App\Models\DebiturHistoryModel();
        $debiturSnapshot = $histModel->getLatestForPengajuan($id)
            ?? $histModel->getSnapshotAt((int) $pengajuan['debitur_id'], $pengajuan['created_at'])
            ?? null;

        return view('pimpinan/antrian/view', [
            'page_title'        => 'Detail Pengajuan — Approval',
            'page_subtitle'     => 'No. Aplikasi: ' . ($pengajuan['no_aplikasi'] ?? '—'),
            'pengajuan'         => $pengajuan,
            'summary'           => $summary,
            'history'           => $history,
            'keputusan_history' => $keputusanHistory,
            'pin_exists'        => $pinExists,
            'debitur_snapshot'  => $debiturSnapshot,
        ]);
    }

    public function approve(string $hash)
    {
        $id        = hid_decode($hash);
        $pengajuan = $this->pengajuanModel->find($id);
        if ($pengajuan === null) {
            return redirect()->to('/pimpinan/antrian')->with('error', 'Pengajuan tidak ditemukan.');
        }
        if (! $this->dalamCabang($pengajuan)) {
            return redirect()->to('/pimpinan/antrian')->with('error', 'Pengajuan berada di luar cabang Anda.');
        }
        if ($pengajuan['status'] !== 'RECOMMENDED') {
            return redirect()->to('/pimpinan/antrian/view/' . hid_encode($id))
                ->with('error', 'Pengajuan tidak dalam status RECOMMENDED.');
        }

        $rules = [
            'pin'               => 'required|exact_length[6]|numeric',
            'nominal_disetujui' => 'required|integer|greater_than[0]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->to('/pimpinan/antrian/view/' . hid_encode($id))->with('errors', $this->validator->getErrors());
        }

        $pin = (string) $this->request->getPost('pin');
        if (! $this->verifyPin($pin)) {
            return redirect()->to('/pimpinan/antrian/view/' . hid_encode($id))
                ->with('error', 'PIN salah. Keputusan dibatalkan.');
        }

        $nominalDisetujui = (int) $this->request->getPost('nominal_disetujui');

        $mak        = $this->makModel->findByPengajuan($id);
        $plafondRek = $mak ? (int) $mak['plafond_direkomendasikan'] : 0;
        if ($plafondRek > 0 && $nominalDisetujui > $plafondRek) {
            return redirect()->to('/pimpinan/antrian/view/' . hid_encode($id))
                ->with('error', 'Nominal disetujui (Rp ' . number_format($nominalDisetujui, 0, ',', '.') . ') melebihi plafond rekomendasi Analis (Rp ' . number_format($plafondRek, 0, ',', '.') . ').');
        }

        $this->pengajuanModel->update($id, ['assigned_pimpinan_id' => (int) session('user_id')]);

        $this->keputusanModel->insert([
            'mak_id'            => $mak['id'] ?? null,
            'pengajuan_id'      => $id,
            'pimpinan_id'       => (int) session('user_id'),
            'keputusan'         => 'APPROVED',
            'nominal_disetujui' => $nominalDisetujui,
            'catatan_tambahan'  => $this->request->getPost('catatan_tambahan'),
            'pin_verified'      => 1,
            'ip_address'        => $this->request->getIPAddress(),
            'user_agent'        => substr((string) $this->request->getUserAgent(), 0, 255),
            'tgl_keputusan'     => date('Y-m-d H:i:s'),
        ]);

        $ok = transition_status($id, 'HO_ADMIN_REVIEW', 'Disetujui oleh Pimpinan: ' . session('nama_lengkap') . ' — Nominal: Rp ' . number_format($nominalDisetujui, 0, ',', '.') . '. Diteruskan ke review Kantor Pusat.');

        if (! $ok) {
            return redirect()->to('/pimpinan/antrian/view/' . hid_encode($id))->with('error', 'Gagal mengubah status pengajuan.');
        }

        audit_log('pengajuan', $id, 'status', $pengajuan, ['status' => 'HO_ADMIN_REVIEW', 'nominal_disetujui' => $nominalDisetujui]);

        return redirect()->to('/pimpinan/antrian')->with('success', 'Pengajuan ' . ($pengajuan['no_aplikasi'] ?? '') . ' disetujui & diteruskan ke review Kantor Pusat.');
    }

    public function reject(string $hash)
    {
        $id        = hid_decode($hash);
        $pengajuan = $this->pengajuanModel->find($id);
        if ($pengajuan === null) {
            return redirect()->to('/pimpinan/antrian')->with('error', 'Pengajuan tidak ditemukan.');
        }
        if (! $this->dalamCabang($pengajuan)) {
            return redirect()->to('/pimpinan/antrian')->with('error', 'Pengajuan berada di luar cabang Anda.');
        }
        if ($pengajuan['status'] !== 'RECOMMENDED') {
            return redirect()->to('/pimpinan/antrian/view/' . hid_encode($id))
                ->with('error', 'Pengajuan tidak dalam status RECOMMENDED.');
        }

        $rules = [
            'pin'    => 'required|exact_length[6]|numeric',
            'alasan' => 'required|min_length[10]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->to('/pimpinan/antrian/view/' . hid_encode($id))->with('errors', $this->validator->getErrors());
        }

        $pin = (string) $this->request->getPost('pin');
        if (! $this->verifyPin($pin)) {
            return redirect()->to('/pimpinan/antrian/view/' . hid_encode($id))
                ->with('error', 'PIN salah. Keputusan dibatalkan.');
        }

        $alasan = trim((string) $this->request->getPost('alasan'));
        $this->pengajuanModel->update($id, ['assigned_pimpinan_id' => (int) session('user_id')]);

        $mak = $this->makModel->findByPengajuan($id);
        $this->keputusanModel->insert([
            'mak_id'        => $mak['id'] ?? null,
            'pengajuan_id'  => $id,
            'pimpinan_id'   => (int) session('user_id'),
            'keputusan'     => 'REJECTED',
            'alasan'        => $alasan,
            'pin_verified'  => 1,
            'ip_address'    => $this->request->getIPAddress(),
            'user_agent'    => substr((string) $this->request->getUserAgent(), 0, 255),
            'tgl_keputusan' => date('Y-m-d H:i:s'),
        ]);

        $ok = transition_status($id, 'REJECTED', 'Ditolak oleh Pimpinan: ' . session('nama_lengkap') . ' — Alasan: ' . $alasan);

        if (! $ok) {
            return redirect()->to('/pimpinan/antrian/view/' . hid_encode($id))->with('error', 'Gagal mengubah status pengajuan.');
        }

        audit_log('pengajuan', $id, 'status', $pengajuan, ['status' => 'REJECTED', 'alasan' => $alasan]);

        return redirect()->to('/pimpinan/antrian')->with('success', 'Pengajuan ' . ($pengajuan['no_aplikasi'] ?? '') . ' ditolak.');
    }

    public function returnToAnalis(string $hash)
    {
        $id        = hid_decode($hash);
        $pengajuan = $this->pengajuanModel->find($id);
        if ($pengajuan === null) {
            return redirect()->to('/pimpinan/antrian')->with('error', 'Pengajuan tidak ditemukan.');
        }
        if (! $this->dalamCabang($pengajuan)) {
            return redirect()->to('/pimpinan/antrian')->with('error', 'Pengajuan berada di luar cabang Anda.');
        }
        if ($pengajuan['status'] !== 'RECOMMENDED') {
            return redirect()->to('/pimpinan/antrian/view/' . hid_encode($id))
                ->with('error', 'Pengajuan tidak dalam status RECOMMENDED.');
        }

        $rules = ['catatan' => 'required|min_length[10]'];
        if (! $this->validate($rules)) {
            return redirect()->to('/pimpinan/antrian/view/' . hid_encode($id))->with('errors', $this->validator->getErrors());
        }

        $catatan = trim((string) $this->request->getPost('catatan'));
        $this->pengajuanModel->update($id, ['assigned_pimpinan_id' => (int) session('user_id')]);

        $mak = $this->makModel->findByPengajuan($id);
        $this->keputusanModel->insert([
            'mak_id'        => $mak['id'] ?? null,
            'pengajuan_id'  => $id,
            'pimpinan_id'   => (int) session('user_id'),
            'keputusan'     => 'RETURN',
            'alasan'        => $catatan,
            'pin_verified'  => 0,
            'ip_address'    => $this->request->getIPAddress(),
            'user_agent'    => substr((string) $this->request->getUserAgent(), 0, 255),
            'tgl_keputusan' => date('Y-m-d H:i:s'),
        ]);

        $ok = transition_status($id, 'RETURN_TO_ANALYST', 'Return ke Analis dari Pimpinan: ' . $catatan);

        if (! $ok) {
            return redirect()->to('/pimpinan/antrian/view/' . hid_encode($id))->with('error', 'Gagal mengubah status pengajuan.');
        }

        audit_log('pengajuan', $id, 'status', $pengajuan, ['status' => 'RETURN_TO_ANALYST', 'catatan' => $catatan]);

        return redirect()->to('/pimpinan/antrian')->with('success', 'Pengajuan dikembalikan ke Analis untuk revisi.');
    }

    private function dalamCabang(array $pengajuan): bool
    {
        if (session('role') === 'admin') {
            return true;
        }
        return (int) $pengajuan['cabang_id'] === (int) session('cabang_id');
    }

    private function verifyPin(string $inputPin): bool
    {
        $user = (new UserModel())->find(session('user_id'));
        if (empty($user['pin'])) return false;
        return password_verify($inputPin, $user['pin']);
    }
}
