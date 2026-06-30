<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Data wilayah Indonesia (kode berjenjang berdasarkan panjang code).
 *   provinsi   = 2 digit  (cth: 33)
 *   kota/kab   = 4 digit  (cth: 3374, prefix provinsi)
 *   kecamatan  = 6 digit  (cth: 337406, prefix kota)
 *   kelurahan  = 10 digit (cth: 3374061007, prefix kecamatan)
 */
class WilayahModel extends Model
{
    protected $table         = 'wilayah';
    protected $primaryKey     = 'code';
    protected $returnType     = 'array';
    protected $useTimestamps  = false;
    protected $allowedFields  = ['code', 'nama'];

    /** Daftar provinsi (code 2 digit). */
    public function provinsi(): array
    {
        return $this->where('LENGTH(code)', 2)->orderBy('nama', 'ASC')->findAll();
    }

    /** Kota/Kabupaten dalam satu provinsi (code 4 digit, prefix code provinsi). */
    public function kotaByProvinsi(string $kodeProvinsi): array
    {
        return $this->where('LENGTH(code)', 4)
                    ->like('code', $kodeProvinsi, 'after')
                    ->orderBy('nama', 'ASC')->findAll();
    }

    /** Kecamatan dalam satu kota/kab (code 6 digit, prefix code kota). */
    public function kecamatanByKota(string $kodeKota): array
    {
        return $this->where('LENGTH(code)', 6)
                    ->like('code', $kodeKota, 'after')
                    ->orderBy('nama', 'ASC')->findAll();
    }

    /** Kelurahan dalam satu kecamatan (code 10 digit, prefix code kecamatan). */
    public function kelurahanByKecamatan(string $kodeKecamatan): array
    {
        return $this->where('LENGTH(code)', 10)
                    ->like('code', $kodeKecamatan, 'after')
                    ->orderBy('nama', 'ASC')->findAll();
    }

    /** Nama wilayah untuk satu code (dipakai saat menampilkan kembali alamat tersimpan). */
    public function namaOf(?string $code): ?string
    {
        if (empty($code)) {
            return null;
        }
        $row = $this->find($code);
        return $row['nama'] ?? null;
    }
}
