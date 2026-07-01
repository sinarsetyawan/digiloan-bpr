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
        'duplikat_warning', 'duplikat_warning_note',
        'plafond_diajukan', 'tenor_bulan', 'tujuan_kredit', 'narasi_tujuan',
        'narasi_penggunaan_dana', 'narasi_lama_usaha', 'narasi_usaha_dibangun',
        'narasi_kondisi_prospek', 'narasi_karakter',
        'asesmen_lembaga', 'asesmen_nominal_angsuran', 'asesmen_tgl_jatuh_tempo',
        'created_by', 'assigned_analis_id', 'assigned_pimpinan_id', 'submitted_at',
    ];

    /** Status yang dihitung sebagai "prospek/pengajuan berjalan" (belum final). */
    public const STATUS_PROSPEK = [
        'DRAFT', 'PROSPEK', 'NEW_SUBMISSION', 'UNDER_REVIEW',
        'NEED_REVISION', 'READY_TO_RECOMMEND', 'RECOMMENDED', 'RETURN_TO_ANALYST',
        'HO_ADMIN_REVIEW', 'HO_REVIEWER_REVIEW', 'HO_RISK_REVIEW', 'HO_BISNIS_REVIEW',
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
        $builder = $this->select('pengajuan.*, debitur.nama_lengkap as debitur_nama, debitur.nik, debitur.klasifikasi_debitur, master_cabang.kode_cabang, master_produk_kredit.nama as produk_nama')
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

    /**
     * Hitung jumlah pengajuan per kelompok status (untuk grafik dashboard),
     * opsional difilter per cabang. Mengembalikan jumlah + persentase.
     */
    public function countByStatus(?int $cabangId = null): array
    {
        $base = function () use ($cabangId) {
            $b = $this->builder()->where('deleted_at', null);
            if ($cabangId !== null) {
                $b->where('cabang_id', $cabangId);
            }
            return $b;
        };

        $prospek  = (clone $base())->whereIn('status', self::STATUS_PROSPEK)->countAllResults();
        $approve  = (clone $base())->where('status', 'APPROVED')->countAllResults();
        $ditolak  = (clone $base())->where('status', 'REJECTED')->countAllResults();
        $total    = $prospek + $approve + $ditolak;

        $pct = static fn (int $n): float => $total > 0 ? round($n / $total * 100, 1) : 0.0;

        return [
            'prospek'  => $prospek,
            'approve'  => $approve,
            'ditolak'  => $ditolak,
            'total'    => $total,
            'pct'      => [
                'prospek' => $pct($prospek),
                'approve' => $pct($approve),
                'ditolak' => $pct($ditolak),
            ],
        ];
    }

    /**
     * Cari pengajuan di cabang LAIN yang memakai NIK debitur atau NIK pasangan
     * yang sama (antisipasi double kredit lintas cabang).
     *
     * @param string[] $niks  Daftar NIK (debitur + pasangan), sudah difilter non-kosong.
     * @return array[]        Baris konflik: no_aplikasi, nama_cabang, kode_cabang, status.
     */
    public function findDuplicateLintasCabang(array $niks, int $cabangId, ?int $excludePengajuanId = null): array
    {
        $niks = array_values(array_unique(array_filter($niks, static fn ($n) => $n !== null && $n !== '')));
        if (empty($niks)) {
            return [];
        }

        $builder = $this->db->table('pengajuan p')
            ->select('p.no_aplikasi, p.status, c.nama_cabang, c.kode_cabang, d.nama_lengkap')
            ->join('debitur d', 'd.id = p.debitur_id', 'left')
            ->join('master_cabang c', 'c.id = p.cabang_id', 'left')
            ->join('pasangan_debitur pas', 'pas.debitur_id = d.id', 'left')
            ->where('p.deleted_at', null)
            ->where('p.cabang_id !=', $cabangId)
            ->groupStart()
                ->whereIn('d.nik', $niks)
                ->orWhereIn('pas.nik_pasangan', $niks)
            ->groupEnd();

        if ($excludePengajuanId !== null) {
            $builder->where('p.id !=', $excludePengajuanId);
        }

        return $builder->groupBy('p.no_aplikasi, p.status, c.nama_cabang, c.kode_cabang, d.nama_lengkap')
                       ->get()->getResultArray();
    }
}
