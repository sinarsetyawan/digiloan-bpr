<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukKreditModel extends Model
{
    protected $table         = 'master_produk_kredit';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['kode', 'nama', 'bunga_default_tahun', 'tenor_max_bulan', 'plafond_max', 'is_active'];

    protected $validationRules = [
        'id'   => 'permit_empty|is_natural_no_zero',
        'kode' => 'required|max_length[20]|is_unique[master_produk_kredit.kode,id,{id}]',
        'nama' => 'required|max_length[150]',
        'bunga_default_tahun' => 'required|decimal',
        'tenor_max_bulan'     => 'required|integer',
        'plafond_max'         => 'required|integer',
    ];
}
