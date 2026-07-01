<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'username',
        'email',
        'password',
        'pin',
        'nama_lengkap',
        'role',
        'cabang_id',
        'is_active',
        'is_blacklisted',
        'last_login',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'username'     => 'required|min_length[3]|max_length[100]|is_unique[users.username,id,{id}]',
        'email'        => 'required|valid_email|is_unique[users.email,id,{id}]',
        'nama_lengkap' => 'required|min_length[3]|max_length[200]',
        'role'         => 'required|in_list[sales,analis,pimpinan,admin,administrator,reviewer,pejabat_risk,pejabat_bisnis]',
    ];

    protected $validationMessages = [
        'username' => [
            'required'  => 'Username wajib diisi.',
            'is_unique' => 'Username sudah digunakan.',
        ],
        'email' => [
            'required'  => 'Email wajib diisi.',
            'is_unique' => 'Email sudah terdaftar.',
        ],
        'role' => [
            'in_list' => 'Role harus salah satu dari: sales, analis, pimpinan, admin, administrator, reviewer, pejabat_risk, pejabat_bisnis.',
        ],
    ];

    public function findByUsernameOrEmail(string $login): array|null
    {
        return $this->where('username', $login)
                    ->orWhere('email', $login)
                    ->where('is_active', 1)
                    ->where('is_blacklisted', 0)
                    ->first();
    }

    public function findByEmail(string $email): array|null
    {
        return $this->where('email', $email)
                    ->where('is_active', 1)
                    ->where('is_blacklisted', 0)
                    ->first();
    }

    public function updateLastLogin(int $id): void
    {
        $this->update($id, ['last_login' => date('Y-m-d H:i:s')]);
    }

    public function listWithCabang(int $perPage = 15)
    {
        return $this->select('users.*, master_cabang.nama_cabang')
                    ->join('master_cabang', 'master_cabang.id = users.cabang_id', 'left')
                    ->orderBy('users.id', 'DESC')
                    ->paginate($perPage);
    }
}
