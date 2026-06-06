<?php

namespace App\Controllers\Pimpinan;

use App\Controllers\BaseController;
use App\Models\PengajuanModel;

class Riwayat extends BaseController
{
    protected PengajuanModel $pengajuanModel;

    /** Status yang sudah sampai tahap Pimpinan (sinkron dengan Antrian::view). */
    private const ALLOWED = [
        'RECOMMENDED', 'APPROVED', 'REJECTED', 'RETURN_TO_ANALYST',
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
            'page_subtitle' => 'Pengajuan yang sudah sampai tahap Pimpinan di cabang Anda',
            'rows'          => $rows,
            'pager'         => $this->pengajuanModel->pager,
            'keyword'       => $keyword,
            'statusFilter'  => $status,
            'allowed'       => self::ALLOWED,
            'detail_base'   => 'pimpinan/antrian/view/',
        ]);
    }
}
