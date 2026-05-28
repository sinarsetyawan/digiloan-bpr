<?php

namespace App\Models;

use CodeIgniter\Model;

class CabangModel extends Model
{
    protected $table         = 's_master_cabang';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['kode_cabang', 'nama_cabang', 'alamat', 'is_active'];

    protected $validationRules = [
        'kode_cabang' => 'required|max_length[10]|is_unique[s_master_cabang.kode_cabang,id,{id}]',
        'nama_cabang' => 'required|max_length[150]',
    ];
}
