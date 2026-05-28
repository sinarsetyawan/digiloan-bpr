<?php

namespace App\Models;

use CodeIgniter\Model;

class PengajuanModel extends Model
{
    protected $table            = 's_pengajuan';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $deletedField     = 'deleted_at';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'no_aplikasi', 'debitur_id', 'cabang_id', 'produk_kredit_id', 'status',
        'plafond_diajukan', 'tenor_bulan', 'tujuan_kredit', 'narasi_tujuan',
        'created_by', 'assigned_analis_id', 'assigned_pimpinan_id', 'submitted_at',
    ];

    protected $validationRules = [
        'debitur_id'       => 'required|integer',
        'cabang_id'        => 'required|integer',
        'produk_kredit_id' => 'required|integer',
        'plafond_diajukan' => 'required|integer|greater_than[0]',
        'tenor_bulan'      => 'required|integer|greater_than[0]',
        'tujuan_kredit'    => 'required|in_list[Modal Usaha,Investasi]',
    ];

    public function generateNoAplikasi(int $cabangId): string
    {
        $cabang = (new CabangModel())->find($cabangId);
        $kode   = $cabang['kode_cabang'] ?? 'XXX';
        $bulan  = date('m');
        $tahun  = date('Y');
        $prefix = sprintf('%s/%s/%s/', $kode, $bulan, $tahun);

        $last = $this->like('no_aplikasi', $prefix, 'after')
                     ->orderBy('id', 'DESC')
                     ->first();

        $seq = 1;
        if ($last !== null && ! empty($last['no_aplikasi'])) {
            $parts = explode('/', $last['no_aplikasi']);
            $seq   = (int) end($parts) + 1;
        }

        return $prefix . str_pad((string) $seq, 5, '0', STR_PAD_LEFT);
    }

    public function findFullDetail(int $id): ?array
    {
        $row = $this->select('s_pengajuan.*, s_debitur.nik, s_debitur.nama_lengkap as debitur_nama, s_debitur.no_hp as debitur_hp, s_debitur.alamat as debitur_alamat, s_master_cabang.nama_cabang, s_master_cabang.kode_cabang, s_master_produk_kredit.nama as produk_nama, s_master_produk_kredit.kode as produk_kode')
                    ->join('s_debitur', 's_debitur.id = s_pengajuan.debitur_id', 'left')
                    ->join('s_master_cabang', 's_master_cabang.id = s_pengajuan.cabang_id', 'left')
                    ->join('s_master_produk_kredit', 's_master_produk_kredit.id = s_pengajuan.produk_kredit_id', 'left')
                    ->where('s_pengajuan.id', $id)
                    ->first();

        if ($row === null) {
            return null;
        }

        $row['emergency_contact'] = (new EmergencyContactModel())->where('pengajuan_id', $id)->first();
        $row['dokumen']           = (new DokumenUploadModel())->where('pengajuan_id', $id)->findAll();
        return $row;
    }

    public function paginateWithDebitur(?string $statusFilter = null, ?string $keyword = null, int $perPage = 15)
    {
        $builder = $this->select('s_pengajuan.*, s_debitur.nama_lengkap as debitur_nama, s_debitur.nik, s_master_cabang.kode_cabang, s_master_produk_kredit.nama as produk_nama')
                        ->join('s_debitur', 's_debitur.id = s_pengajuan.debitur_id', 'left')
                        ->join('s_master_cabang', 's_master_cabang.id = s_pengajuan.cabang_id', 'left')
                        ->join('s_master_produk_kredit', 's_master_produk_kredit.id = s_pengajuan.produk_kredit_id', 'left');

        if (! empty($statusFilter)) {
            $builder->where('s_pengajuan.status', $statusFilter);
        }

        if (! empty($keyword)) {
            $builder->groupStart()
                    ->like('s_pengajuan.no_aplikasi', $keyword)
                    ->orLike('s_debitur.nama_lengkap', $keyword)
                    ->orLike('s_debitur.nik', $keyword)
                    ->groupEnd();
        }

        return $builder->orderBy('s_pengajuan.id', 'DESC')->paginate($perPage);
    }
}
