<?php

namespace App\Models;

use CodeIgniter\Model;

class AsesmenInstallmentModel extends Model
{
    protected $table         = 'asesmen_installment';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['pengajuan_id', 'lembaga', 'nominal_angsuran', 'tgl_jatuh_tempo'];
}
