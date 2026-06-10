<?php

namespace App\Models;

use CodeIgniter\Model;

class SertifikatAgunanModel extends Model
{
    protected $table         = 'sertifikat_agunan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'detail_agunan_id', 'urutan', 'jenis_sertifikat', 'no_sertifikat',
        'nama_pemegang_hak', 'no_telp_pemegang_hak', 'hubungan_pemegang_hak',
        'tanggal_sertifikat', 'tgl_berakhir', 'luas_tanah',
    ];

    public function getByDetail(int $detailAgunanId): array
    {
        return $this->where('detail_agunan_id', $detailAgunanId)->orderBy('urutan', 'ASC')->findAll();
    }
}
