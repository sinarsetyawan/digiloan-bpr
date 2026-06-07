<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SeedParameterUsiaKendaraan extends Migration
{
    public function up()
    {
        $now  = date('Y-m-d H:i:s');
        $rows = [
            [
                'param_key'   => 'usia_max_mobil',
                'param_value' => '15',
                'param_type'  => 'number',
                'keterangan'  => 'Batas usia maksimum mobil saat jatuh tempo (tahun)',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'param_key'   => 'usia_max_motor',
                'param_value' => '8',
                'param_type'  => 'number',
                'keterangan'  => 'Batas usia maksimum motor saat jatuh tempo (tahun)',
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ];

        foreach ($rows as $row) {
            $exists = $this->db->table('parameter_sistem')->where('param_key', $row['param_key'])->countAllResults() > 0;
            if (! $exists) {
                $this->db->table('parameter_sistem')->insert($row);
            }
        }
    }

    public function down()
    {
        $this->db->table('parameter_sistem')
            ->whereIn('param_key', ['usia_max_mobil', 'usia_max_motor'])
            ->delete();
    }
}
