<?php

namespace App\Models;

use CodeIgniter\Model;

class DokumenUploadModel extends Model
{
    protected $table            = 's_dokumen_upload';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = '';
    protected $allowedFields    = ['pengajuan_id', 'jenis_dokumen', 'file_name', 'file_path', 'mime_type', 'file_size', 'uploaded_by'];

    protected $validationRules = [
        'pengajuan_id'  => 'required|integer',
        'jenis_dokumen' => 'required|in_list[ktp,kk,dokumen_usaha,dokumen_agunan,lainnya]',
        'file_name'     => 'required',
        'file_path'     => 'required',
    ];
}
