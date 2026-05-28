<?php

namespace App\Models;

use CodeIgniter\Model;

class JenisUsahaModel extends Model
{
    protected $table         = 's_master_jenis_usaha';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['nama', 'deskripsi', 'is_active'];

    protected $validationRules = [
        'nama' => 'required|max_length[150]',
    ];
}
