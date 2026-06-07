<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDokumenAgunanKendaraanTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'agunan_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'jenis'       => ['type' => 'VARCHAR', 'constraint' => 40], // bpkb,stnk,ktp,faktur,pajak,foto_*,polis,lainnya
            'file_name'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'file_path'   => ['type' => 'VARCHAR', 'constraint' => 500],
            'mime_type'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'file_size'   => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'uploaded_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('agunan_id');
        $this->forge->addForeignKey('agunan_id', 'agunan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('dokumen_agunan_kendaraan');
    }

    public function down()
    {
        $this->forge->dropTable('dokumen_agunan_kendaraan');
    }
}
