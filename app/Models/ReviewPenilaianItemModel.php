<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewPenilaianItemModel extends Model
{
    protected $table         = 'review_penilaian_item';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['penilaian_id', 'modul_id', 'checklist_item_id', 'skor', 'keterangan'];

    public function getByPenilaian(int $penilaianId): array
    {
        return $this->where('penilaian_id', $penilaianId)->findAll();
    }
}
