<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewPenilaianModel extends Model
{
    protected $table         = 'review_penilaian';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $allowedFields = [
        'pengajuan_id', 'jenjang', 'penilai_id',
        'plafond', 'tenor', 'rekomendasi_analisa', 'catatan_syarat',
        'total_skor', 'kategori', 'keputusan',
    ];

    /** Riwayat penilaian semua jenjang untuk satu pengajuan (terurut jenjang). */
    public function historyByPengajuan(int $pengajuanId): array
    {
        $rows = $this->select('review_penilaian.*, users.nama_lengkap as penilai_nama')
                     ->join('users', 'users.id = review_penilaian.penilai_id', 'left')
                     ->where('pengajuan_id', $pengajuanId)
                     ->orderBy('review_penilaian.id', 'ASC')
                     ->findAll();
        return $rows;
    }
}
