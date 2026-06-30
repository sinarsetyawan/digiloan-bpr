<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAlamatWilayahToDebitur extends Migration
{
    public function up()
    {
        $this->forge->addColumn('debitur', [
            // Alamat sesuai KTP
            'ktp_jalan'      => ['type' => 'TEXT', 'null' => true, 'after' => 'alamat'],
            'ktp_provinsi'   => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true, 'after' => 'ktp_jalan'],
            'ktp_kota'       => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true, 'after' => 'ktp_provinsi'],
            'ktp_kecamatan'  => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true, 'after' => 'ktp_kota'],
            'ktp_kelurahan'  => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true, 'after' => 'ktp_kecamatan'],
            'ktp_kodepos'    => ['type' => 'VARCHAR', 'constraint' => 5,  'null' => true, 'after' => 'ktp_kelurahan'],
            // Alamat tinggal / domisili
            'dom_jalan'      => ['type' => 'TEXT', 'null' => true, 'after' => 'ktp_kodepos'],
            'dom_provinsi'   => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true, 'after' => 'dom_jalan'],
            'dom_kota'       => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true, 'after' => 'dom_provinsi'],
            'dom_kecamatan'  => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true, 'after' => 'dom_kota'],
            'dom_kelurahan'  => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true, 'after' => 'dom_kecamatan'],
            'dom_kodepos'    => ['type' => 'VARCHAR', 'constraint' => 5,  'null' => true, 'after' => 'dom_kelurahan'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('debitur', [
            'ktp_jalan', 'ktp_provinsi', 'ktp_kota', 'ktp_kecamatan', 'ktp_kelurahan', 'ktp_kodepos',
            'dom_jalan', 'dom_provinsi', 'dom_kota', 'dom_kecamatan', 'dom_kelurahan', 'dom_kodepos',
        ]);
    }
}
