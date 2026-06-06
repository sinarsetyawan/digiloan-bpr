<?php

namespace App\Models;

use CodeIgniter\Model;

class PengajuanModel extends Model
{
    protected $table            = 'pengajuan';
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
        $row = $this->select('pengajuan.*, debitur.nik, debitur.nama_lengkap as debitur_nama, debitur.no_hp as debitur_hp, debitur.alamat as debitur_alamat, master_cabang.nama_cabang, master_cabang.kode_cabang, master_produk_kredit.nama as produk_nama, master_produk_kredit.kode as produk_kode')
                    ->join('debitur', 'debitur.id = pengajuan.debitur_id', 'left')
                    ->join('master_cabang', 'master_cabang.id = pengajuan.cabang_id', 'left')
                    ->join('master_produk_kredit', 'master_produk_kredit.id = pengajuan.produk_kredit_id', 'left')
                    ->where('pengajuan.id', $id)
                    ->first();

        if ($row === null) {
            return null;
        }

        $row['emergency_contact'] = (new EmergencyContactModel())->where('pengajuan_id', $id)->first();
        $row['dokumen']           = (new DokumenUploadModel())->where('pengajuan_id', $id)->findAll();
        return $row;
    }

    public function paginateWithDebitur(?string $statusFilter = null, ?string $keyword = null, int $perPage = 15, ?int $cabangId = null)
    {
        $builder = $this->select('pengajuan.*, debitur.nama_lengkap as debitur_nama, debitur.nik, master_cabang.kode_cabang, master_produk_kredit.nama as produk_nama')
                        ->join('debitur', 'debitur.id = pengajuan.debitur_id', 'left')
                        ->join('master_cabang', 'master_cabang.id = pengajuan.cabang_id', 'left')
                        ->join('master_produk_kredit', 'master_produk_kredit.id = pengajuan.produk_kredit_id', 'left');

        if ($cabangId !== null) {
            $builder->where('pengajuan.cabang_id', $cabangId);
        }

        if (! empty($statusFilter)) {
            $builder->where('pengajuan.status', $statusFilter);
        }

        if (! empty($keyword)) {
            $builder->groupStart()
                    ->like('pengajuan.no_aplikasi', $keyword)
                    ->orLike('debitur.nama_lengkap', $keyword)
                    ->orLike('debitur.nik', $keyword)
                    ->groupEnd();
        }

        return $builder->orderBy('pengajuan.id', 'DESC')->paginate($perPage);
    }

    /**
     * Riwayat pengajuan read-only: dibatasi ke daftar status yang diizinkan
     * (mis. per role), dengan opsi filter status tunggal, keyword, dan scope cabang.
     */
    public function paginateRiwayat(array $allowedStatuses, ?string $statusFilter = null, ?string $keyword = null, int $perPage = 15, ?int $cabangId = null)
    {
        $builder = $this->select('pengajuan.*, debitur.nama_lengkap as debitur_nama, debitur.nik, master_cabang.kode_cabang, master_produk_kredit.nama as produk_nama')
                        ->join('debitur', 'debitur.id = pengajuan.debitur_id', 'left')
                        ->join('master_cabang', 'master_cabang.id = pengajuan.cabang_id', 'left')
                        ->join('master_produk_kredit', 'master_produk_kredit.id = pengajuan.produk_kredit_id', 'left')
                        ->whereIn('pengajuan.status', $allowedStatuses);

        if ($cabangId !== null) {
            $builder->where('pengajuan.cabang_id', $cabangId);
        }

        if (! empty($statusFilter) && in_array($statusFilter, $allowedStatuses, true)) {
            $builder->where('pengajuan.status', $statusFilter);
        }

        if (! empty($keyword)) {
            $builder->groupStart()
                    ->like('pengajuan.no_aplikasi', $keyword)
                    ->orLike('debitur.nama_lengkap', $keyword)
                    ->orLike('debitur.nik', $keyword)
                    ->groupEnd();
        }

        return $builder->orderBy('pengajuan.submitted_at', 'DESC')->paginate($perPage);
    }
}
