<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SeedReviewModulDefault extends Migration
{
    public function up()
    {
        // Jangan seed ulang jika sudah ada data
        if ($this->db->table('review_modul')->countAllResults() > 0) {
            return;
        }

        $now = date('Y-m-d H:i:s');

        $modules = [
            ['kode' => 'A', 'nama' => 'Review Dokumen & Data Debitur', 'bobot' => 15, 'items' => [
                'Identitas Debitur lengkap',
                'Data Pasangan lengkap',
                'Data Usaha lengkap',
                'Dokumen Kredit lengkap',
                'Dokumen Agunan lengkap',
            ]],
            ['kode' => 'B', 'nama' => 'Review Analisa Keuangan', 'bobot' => 30, 'items' => [
                'Pendapatan masuk akal',
                'Biaya usaha realistis',
                'Laba bersih sesuai',
                'RPC sesuai ketentuan',
                'IDIR sesuai ketentuan',
                'Angsuran sesuai kemampuan',
            ]],
            ['kode' => 'C', 'nama' => 'Review Analisa Agunan', 'bobot' => 25, 'items' => [
                'Legalitas agunan',
                'Taksasi sesuai',
                'Data pembanding memadai',
                'Nilai likuidasi benar',
                'LTV sesuai ketentuan',
            ]],
            ['kode' => 'D', 'nama' => 'Review Kepatuhan', 'bobot' => 20, 'items' => [
                'Sesuai SOP',
                'Sesuai Kebijakan Kredit',
                'Sesuai Delegasi Wewenang',
                'Tidak ada conflict of interest',
            ]],
            ['kode' => 'E', 'nama' => 'Review Narasi Analis', 'bobot' => 10, 'items' => [
                'Kesimpulan logis',
                'Rekomendasi didukung analisa',
            ]],
        ];

        $urut = 1;
        foreach ($modules as $m) {
            $this->db->table('review_modul')->insert([
                'kode'       => $m['kode'],
                'nama'       => $m['nama'],
                'bobot'      => $m['bobot'],
                'urutan'     => $urut,
                'is_active'  => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $modulId = $this->db->insertID();

            $ui = 1;
            foreach ($m['items'] as $teks) {
                $this->db->table('review_checklist_item')->insert([
                    'modul_id'   => $modulId,
                    'teks'       => $teks,
                    'urutan'     => $ui,
                    'is_active'  => 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $ui++;
            }
            $urut++;
        }
    }

    public function down()
    {
        $this->db->table('review_checklist_item')->truncate();
        $this->db->table('review_modul')->truncate();
    }
}
