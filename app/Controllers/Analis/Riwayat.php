<?php

namespace App\Controllers\Analis;

use App\Controllers\BaseController;
use App\Models\PengajuanModel;

class Riwayat extends BaseController
{
    protected PengajuanModel $pengajuanModel;

    /** Status yang dianggap "sudah masuk proses" untuk riwayat Analis. */
    private const ALLOWED = [
        'UNDER_REVIEW', 'NEED_REVISION', 'RETURN_TO_ANALYST',
        'READY_TO_RECOMMEND', 'RECOMMENDED', 'APPROVED', 'REJECTED',
    ];

    public function __construct()
    {
        $this->pengajuanModel = new PengajuanModel();
    }

    public function index(): string
    {
        $status   = $this->request->getGet('status');
        $keyword  = $this->request->getGet('q');
        $cabangId = session('role') !== 'admin' ? (int) session('cabang_id') : null;

        $rows = $this->pengajuanModel->paginateRiwayat(self::ALLOWED, $status, $keyword, 15, $cabangId);

        return view('riwayat/index', [
            'page_title'    => 'Riwayat Pengajuan',
            'page_subtitle' => 'Pengajuan yang sudah diproses di cabang Anda',
            'rows'          => $rows,
            'pager'         => $this->pengajuanModel->pager,
            'keyword'       => $keyword,
            'statusFilter'  => $status,
            'allowed'       => self::ALLOWED,
            'detail_base'   => 'analis/antrian/view/',
        ]);
    }
}
