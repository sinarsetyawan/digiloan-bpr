<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Tabel baru khusus kendaraan — bukan pembanding_agunan (tanah/bangunan) yang sudah ada.
 * Menyimpan 2 baris kendaraan pembanding per detail_agunan_kendaraan (referensi kreda).
 */
class CreatePembandingAgunanKendaraanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'                         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'detail_agunan_kendaraan_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'urutan'                     => ['type' => 'INT', 'constraint' => 2, 'default' => 1], // 1 | 2
            'merk'                       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'model'                      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'tahun'                      => ['type' => 'INT', 'constraint' => 4, 'null' => true],
            'umur_kendaraan'             => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'jarak_tempuh'               => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'kondisi_body'               => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'service_kendaraan'          => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'sumber_informasi'           => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'harga_penawaran'            => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'diskon_persen'              => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 15],
            'harga_taksasi'              => ['type' => 'BIGINT', 'constraint' => 20, 'default' => 0],
            'foto_path'                  => ['type' => 'VARCHAR', 'constraint' => 500, 'null' => true],
            'created_at'                 => ['type' => 'DATETIME', 'null' => true],
            'updated_at'                 => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('detail_agunan_kendaraan_id');
        $this->forge->createTable('pembanding_agunan_kendaraan');
    }

    public function down()
    {
        $this->forge->dropTable('pembanding_agunan_kendaraan');
    }
}
