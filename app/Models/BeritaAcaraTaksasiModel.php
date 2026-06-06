<?php

namespace App\Models;

use CodeIgniter\Model;

class BeritaAcaraTaksasiModel extends Model
{
    protected $table         = 'berita_acara_taksasi';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'agunan_id', 'tanggal_ba', 'pelaksana_analis', 'kepala_unit', 'pendamping',
        'hubungan_pemilik', 'tujuan_fasilitas', 'no_surat_permohonan', 'tgl_surat',
        'asumsi_syarat', 'kesimpulan_rekomendasi',
    ];

    public function findByAgunan(int $agunanId): ?array
    {
        return $this->where('agunan_id', $agunanId)->first();
    }
}
