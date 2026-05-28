<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDokumenUploadTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'pengajuan_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'jenis_dokumen'  => ['type' => 'VARCHAR', 'constraint' => 30],
            'file_name'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'file_path'      => ['type' => 'VARCHAR', 'constraint' => 500],
            'mime_type'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'file_size'      => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'uploaded_by'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('pengajuan_id');
        $this->forge->addForeignKey('pengajuan_id', 's_pengajuan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('s_dokumen_upload');
    }

    public function down()
    {
        $this->forge->dropTable('s_dokumen_upload');
    }
}
