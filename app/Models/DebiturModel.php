<?php

namespace App\Models;

use CodeIgniter\Model;

class DebiturModel extends Model
{
    protected $table            = 's_debitur';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $deletedField     = 'deleted_at';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'nik', 'no_kk', 'nama_lengkap', 'alamat', 'no_telp', 'no_hp',
        'jenis_kelamin', 'status_perkawinan', 'tempat_lahir', 'tanggal_lahir',
        'pendidikan', 'nama_ibu', 'status_tempat_tinggal',
        'jenis_usaha_id', 'jenis_usaha_text', 'alamat_usaha', 'created_by',
    ];

    protected $validationRules = [
        'nik'           => 'required|exact_length[16]|is_unique[s_debitur.nik,id,{id}]',
        'nama_lengkap'  => 'required|max_length[200]',
        'alamat'        => 'required',
        'no_hp'         => 'required|max_length[25]',
        'jenis_kelamin' => 'required|in_list[L,P]',
        'tempat_lahir'  => 'required|max_length[100]',
        'tanggal_lahir' => 'required|valid_date',
    ];

    protected $validationMessages = [
        'nik' => [
            'required'     => 'NIK wajib diisi.',
            'exact_length' => 'NIK harus 16 digit.',
            'is_unique'    => 'NIK sudah terdaftar di sistem.',
        ],
    ];

    public function findWithPasangan(int $id): ?array
    {
        $debitur = $this->find($id);
        if ($debitur === null) {
            return null;
        }

        $pasangan = (new PasanganDebiturModel())->where('debitur_id', $id)->findAll();
        $debitur['pasangan'] = $pasangan;
        return $debitur;
    }

    public function searchPaginate(?string $keyword = null, int $perPage = 15)
    {
        $builder = $this->select('s_debitur.*, s_master_jenis_usaha.nama as jenis_usaha_nama')
                        ->join('s_master_jenis_usaha', 's_master_jenis_usaha.id = s_debitur.jenis_usaha_id', 'left');

        if (! empty($keyword)) {
            $builder->groupStart()
                    ->like('s_debitur.nama_lengkap', $keyword)
                    ->orLike('s_debitur.nik', $keyword)
                    ->orLike('s_debitur.no_hp', $keyword)
                    ->groupEnd();
        }

        return $builder->orderBy('s_debitur.id', 'DESC')->paginate($perPage);
    }
}
