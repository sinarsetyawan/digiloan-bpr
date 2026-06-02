<?php

namespace App\Models;

use CodeIgniter\Model;

class PasswordResetModel extends Model
{
    protected $table            = 'password_resets';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'email',
        'token',
        'used',
        'expires_at',
        'created_at',
    ];

    protected $useTimestamps = false;

    /**
     * Masa berlaku token (menit).
     */
    private const EXPIRY_MINUTES = 60;

    /**
     * Buat token reset untuk sebuah email.
     * Token lama yang masih aktif untuk email ini ditandai used agar
     * hanya satu link aktif pada satu waktu.
     *
     * @return string Token mentah (untuk dikirim via email).
     */
    public function createToken(string $email): string
    {
        // Invalidasi token lama yang belum dipakai
        $this->where('email', $email)->where('used', 0)->set('used', 1)->update();

        $raw = bin2hex(random_bytes(32));

        $this->insert([
            'email'      => $email,
            'token'      => hash('sha256', $raw),
            'used'       => 0,
            'expires_at' => date('Y-m-d H:i:s', time() + self::EXPIRY_MINUTES * 60),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $raw;
    }

    /**
     * Cari token yang masih valid (belum dipakai & belum kadaluarsa).
     */
    public function findValidByToken(string $rawToken): ?array
    {
        return $this->where('token', hash('sha256', $rawToken))
                    ->where('used', 0)
                    ->where('expires_at >=', date('Y-m-d H:i:s'))
                    ->first();
    }

    public function markUsed(int $id): void
    {
        $this->update($id, ['used' => 1]);
    }
}
