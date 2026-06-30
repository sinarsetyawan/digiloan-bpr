<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Import data wilayah dari file wilayah.sql (root project).
 *
 * File berisi statement: INSERT INTO m_param ("key",code,value,...) VALUES ('99','CODE','NAMA',...)
 * Kita ambil pasangan (code, nama) dan masukkan ke tabel `wilayah`.
 * Panjang code menentukan level: 2=provinsi, 4=kota/kab, 6=kecamatan, 10=kelurahan.
 *
 * Jalankan: php spark db:seed WilayahSeeder
 */
class WilayahSeeder extends Seeder
{
    public function run()
    {
        $sqlFile = ROOTPATH . '../wilayah.sql';
        if (! is_file($sqlFile)) {
            // fallback: cek di root project (satu level di atas folder kreditur)
            $sqlFile = dirname(ROOTPATH, 1) . '/wilayah.sql';
        }
        if (! is_file($sqlFile)) {
            \CodeIgniter\CLI\CLI::error('File wilayah.sql tidak ditemukan di ' . $sqlFile);
            return;
        }

        $contents = file_get_contents($sqlFile);

        // Match tuple: ('99','CODE','NAMA', ... ) — NAMA boleh mengandung '' (escaped apostrophe)
        preg_match_all("/\\('99','(\\d+)','((?:[^']|'')*)'/", $contents, $matches, PREG_SET_ORDER);

        $rows = [];
        foreach ($matches as $m) {
            $code = $m[1];
            $nama = str_replace("''", "'", $m[2]);
            // dedup by code (map terakhir menang)
            $rows[$code] = ['code' => $code, 'nama' => $nama];
        }

        $db = \Config\Database::connect();
        $db->table('wilayah')->truncate();

        $batch = [];
        $total = 0;
        foreach ($rows as $row) {
            $batch[] = $row;
            if (count($batch) >= 2000) {
                $db->table('wilayah')->insertBatch($batch);
                $total += count($batch);
                $batch = [];
            }
        }
        if (! empty($batch)) {
            $db->table('wilayah')->insertBatch($batch);
            $total += count($batch);
        }

        if (class_exists(\CodeIgniter\CLI\CLI::class)) {
            \CodeIgniter\CLI\CLI::write("Wilayah terimport: {$total} baris.", 'green');
        }
    }
}
