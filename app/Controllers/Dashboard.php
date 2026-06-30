<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index(): string
    {
        // Summary stats — replace with real Model queries when ready
        $stats = [
            'total_nasabah'           => 0,
            'kredit_aktif'            => 0,
            'kredit_pending'          => 0,
            'total_pinjaman_formatted'=> '0',
            'pinjaman_bulan_ini'      => '0',
            'total_tunggakan'         => 0,
            'nilai_tunggakan'         => '0',
        ];

        /*
        |--------------------------------------------------------------
        | Contoh penggunaan model (aktifkan setelah model tersedia):
        |--------------------------------------------------------------
        | $nasabahModel  = new \App\Models\NasabahModel();
        | $kreditModel   = new \App\Models\KreditModel();
        |
        | $stats['total_nasabah']            = $nasabahModel->countAll();
        | $stats['kredit_aktif']             = $kreditModel->where('status', 'aktif')->countAllResults();
        | $stats['kredit_pending']           = $kreditModel->where('status', 'pending')->countAllResults();
        | $totalPinjaman                     = $kreditModel->selectSum('jumlah_pinjaman')->get()->getRow()->jumlah_pinjaman ?? 0;
        | $stats['total_pinjaman_formatted'] = number_format($totalPinjaman, 0, ',', '.');
        */

        // Grafik prospek per cabang (admin lihat semua cabang)
        $cabangId     = session('role') !== 'admin' ? (int) session('cabang_id') : null;
        $prospekStats = (new \App\Models\PengajuanModel())->countByStatus($cabangId);

        $data = [
            'page_title'        => 'Dashboard',
            'page_subtitle'     => 'Selamat datang kembali, ' . esc(session('nama_lengkap') ?? 'Admin'),
            'stats'             => $stats,
            'prospekStats'      => $prospekStats,
            'prospekScope'      => $cabangId === null ? 'Semua Cabang' : 'Cabang Anda',
            'transaksi'         => [],   // ganti dengan data dari TransaksiModel
            'jatuh_tempo_count' => 5,    // ganti dengan hitungan nyata
        ];

        return view('dashboard/dashboard', $data);
    }
}
