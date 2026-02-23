<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 's_users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'username',
        'email',
        'password',
        'nama_lengkap',
        'role',
        'is_active',
        'last_login',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'username' => 'required|min_length[3]|max_length[100]|is_unique[s_users.username,id,{id}]',
        'email'    => 'required|valid_email|is_unique[s_users.email,id,{id}]',
        'password' => 'required|min_length[6]',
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
        'password' => [
            'required'   => 'Password wajib diisi.',
            'min_length' => 'Password minimal 6 karakter.',
        ],
    ];

    /**
     * Cari user berdasarkan username atau email
     */
    public function findByUsernameOrEmail(string $login): array|null
    {
        return $this->where('username', $login)
                    ->orWhere('email', $login)
                    ->where('is_active', 1)
                    ->first();
    }

    /**
     * Update last_login timestamp
     */
    public function updateLastLogin(int $id): void
    {
        $this->update($id, ['last_login' => date('Y-m-d H:i:s')]);
    }
}
