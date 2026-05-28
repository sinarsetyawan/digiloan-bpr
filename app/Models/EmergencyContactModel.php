<?php

namespace App\Models;

use CodeIgniter\Model;

class EmergencyContactModel extends Model
{
    protected $table         = 's_emergency_contact';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['pengajuan_id', 'nama', 'alamat', 'no_hp', 'hubungan'];

    protected $validationRules = [
        'pengajuan_id' => 'required|integer',
        'nama'         => 'required|max_length[200]',
        'no_hp'        => 'required|max_length[25]',
        'hubungan'     => 'required|in_list[Keluarga,Rekan,Lainnya]',
    ];
}
