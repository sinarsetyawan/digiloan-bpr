<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AuditTrailModel;
use App\Models\UserModel;

class AuditTrail extends BaseController
{
    public function index(): string
    {
        $model       = new AuditTrailModel();
        $tableFilter = $this->request->getGet('table') ?: null;
        $userFilter  = $this->request->getGet('user') ? (int) $this->request->getGet('user') : null;

        $rows = $model->paginateWithUser($tableFilter, $userFilter, 15);

        return view('admin/audit_trail/index', [
            'page_title'    => 'Audit Trail',
            'page_subtitle' => 'Log perubahan data sistem',
            'rows'          => $rows,
            'pager'         => $model->pager,
            'tableFilter'   => $tableFilter,
            'userFilter'    => $userFilter,
            'users'         => (new UserModel())->orderBy('nama_lengkap', 'ASC')->findAll(),
        ]);
    }
}
