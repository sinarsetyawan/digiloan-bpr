<?php

namespace App\Models;

use CodeIgniter\Model;

class FasilitasKreditBerjalanModel extends Model
{
    protected $table         = 'fasilitas_kredit_berjalan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'analisa_kunjungan_id', 'nama_bank', 'plafond', 'jangka_waktu', 'angsuran_bulan',
    ];

    public function getByKunjungan(int $analisaKunjunganId): array
    {
        return $this->where('analisa_kunjungan_id', $analisaKunjunganId)->findAll();
    }
}
