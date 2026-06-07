<?php

namespace App\Models;

use CodeIgniter\Model;

class DokumenAgunanKendaraanModel extends Model
{
    protected $table         = 'dokumen_agunan_kendaraan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $allowedFields = ['agunan_id', 'jenis', 'file_name', 'file_path', 'mime_type', 'file_size', 'uploaded_by'];

    public function getByAgunan(int $agunanId): array
    {
        return $this->where('agunan_id', $agunanId)->orderBy('id', 'ASC')->findAll();
    }
}
