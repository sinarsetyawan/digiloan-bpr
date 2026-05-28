<?php

namespace App\Models;

use CodeIgniter\Model;

class PasanganDebiturModel extends Model
{
    protected $table         = 's_pasangan_debitur';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['debitur_id', 'nama', 'nik_pasangan', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'no_hp'];

    protected $validationRules = [
        'debitur_id' => 'required|integer',
        'nama'       => 'required|max_length[200]',
    ];
}
