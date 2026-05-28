<?php

namespace App\Models;

use CodeIgniter\Model;

class StatusHistoryModel extends Model
{
    protected $table         = 'status_history';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['pengajuan_id', 'status_from', 'status_to', 'catatan', 'changed_by', 'changed_at'];

    public function getHistory(int $pengajuanId): array
    {
        return $this->select('status_history.*, users.nama_lengkap as changed_by_name')
                    ->join('users', 'users.id = status_history.changed_by', 'left')
                    ->where('pengajuan_id', $pengajuanId)
                    ->orderBy('changed_at', 'ASC')
                    ->findAll();
    }
}
