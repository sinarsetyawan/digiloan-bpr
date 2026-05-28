<?php

namespace App\Models;

use CodeIgniter\Model;

class AgunanModel extends Model
{
    protected $table         = 'agunan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'pengajuan_id', 'jenis_agunan', 'jumlah', 'nilai_taksasi', 'created_by',
    ];

    public function findByPengajuan(int $pengajuanId): array
    {
        return $this->where('pengajuan_id', $pengajuanId)->findAll();
    }
}
