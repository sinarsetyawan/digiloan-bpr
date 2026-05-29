<?php

namespace App\Models;

use CodeIgniter\Model;

class DebiturHistoryModel extends Model
{
    protected $table         = 'debitur_history';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'debitur_id', 'pengajuan_id', 'action', 'snapshot_data', 'changed_by', 'changed_at',
    ];

    public function saveSnapshot(int $debiturId, array $data, string $action, int $userId, ?int $pengajuanId = null): void
    {
        $this->insert([
            'debitur_id'    => $debiturId,
            'pengajuan_id'  => $pengajuanId,
            'action'        => $action,
            'snapshot_data' => json_encode($data, JSON_UNESCAPED_UNICODE),
            'changed_by'    => $userId,
            'changed_at'    => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Snapshot terbaru yang terikat ke pengajuan tertentu.
     */
    public function getLatestForPengajuan(int $pengajuanId): ?array
    {
        $row = $this->where('pengajuan_id', $pengajuanId)
                    ->orderBy('changed_at', 'DESC')
                    ->first();

        return $row ? json_decode($row['snapshot_data'], true) : null;
    }

    /**
     * Fallback: snapshot debitur paling mutakhir pada/sebelum waktu tertentu.
     */
    public function getSnapshotAt(int $debiturId, string $beforeOrAt): ?array
    {
        $row = $this->where('debitur_id', $debiturId)
                    ->where('changed_at <=', $beforeOrAt)
                    ->orderBy('changed_at', 'DESC')
                    ->first();

        return $row ? json_decode($row['snapshot_data'], true) : null;
    }
}
