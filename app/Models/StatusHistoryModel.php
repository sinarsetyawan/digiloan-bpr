<?php

namespace App\Models;

use CodeIgniter\Model;

class StatusHistoryModel extends Model
{
    protected $table         = 's_status_history';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['pengajuan_id', 'status_from', 'status_to', 'catatan', 'changed_by', 'changed_at'];

    public function getHistory(int $pengajuanId): array
    {
        return $this->select('s_status_history.*, s_users.nama_lengkap as changed_by_name')
                    ->join('s_users', 's_users.id = s_status_history.changed_by', 'left')
                    ->where('pengajuan_id', $pengajuanId)
                    ->orderBy('changed_at', 'ASC')
                    ->findAll();
    }
}
