<?php

namespace App\Models;

use CodeIgniter\Model;

class PembandingAgunanModel extends Model
{
    protected $table         = 'pembanding_agunan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'detail_agunan_id', 'urutan', 'alamat', 'jarak',
        'nama_yang_dihubungi', 'no_telepon', 'luas_tanah', 'luas_bangunan',
        'jenis_sertifikat', 'harga_penawaran',
    ];

    public function getByDetail(int $detailAgunanId): array
    {
        return $this->where('detail_agunan_id', $detailAgunanId)->orderBy('urutan', 'ASC')->findAll();
    }
}
