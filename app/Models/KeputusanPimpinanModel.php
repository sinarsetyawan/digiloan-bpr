<?php

namespace App\Models;

use CodeIgniter\Model;

class KeputusanPimpinanModel extends Model
{
    protected $table         = 'keputusan_pimpinan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $allowedFields = [
        'mak_id', 'pengajuan_id', 'pimpinan_id',
        'keputusan', 'nominal_disetujui',
        'alasan', 'catatan_tambahan',
        'pin_verified', 'ip_address', 'user_agent',
        'tgl_keputusan',
    ];

    public function latestByPengajuan(int $pengajuanId): ?array
    {
        return $this->where('pengajuan_id', $pengajuanId)
                    ->orderBy('id', 'DESC')
                    ->first();
    }

    public function historyByPengajuan(int $pengajuanId): array
    {
        return $this->select('keputusan_pimpinan.*, users.nama_lengkap as pimpinan_nama')
                    ->join('users', 'users.id = keputusan_pimpinan.pimpinan_id', 'left')
                    ->where('pengajuan_id', $pengajuanId)
                    ->orderBy('keputusan_pimpinan.id', 'DESC')
                    ->findAll();
    }
}
