<?php

namespace App\Models;

use CodeIgniter\Model;

class PbgAgunanModel extends Model
{
    protected $table         = 'pbg_agunan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'detail_agunan_id', 'no_pbg', 'nama_di_pbg', 'tanggal_pbg',
        'luas_bangunan_pbg', 'luas_bangunan_aktual', 'luas_tanah_pbg', 'luas_tanah_sertifikat',
    ];

    public function findByDetail(int $detailAgunanId): ?array
    {
        return $this->where('detail_agunan_id', $detailAgunanId)->first();
    }
}
