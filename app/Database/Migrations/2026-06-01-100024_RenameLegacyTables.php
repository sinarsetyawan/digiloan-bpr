<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RenameLegacyTables extends Migration
{
    public function up()
    {
        $tables = [
            's_users'                => 'users',
            's_master_cabang'        => 'master_cabang',
            's_master_jenis_usaha'   => 'master_jenis_usaha',
            's_master_jenis_agunan'  => 'master_jenis_agunan',
            's_master_produk_kredit' => 'master_produk_kredit',
            's_parameter_sistem'     => 'parameter_sistem',
            's_debitur'              => 'debitur',
            's_pasangan_debitur'     => 'pasangan_debitur',
            's_pengajuan'            => 'pengajuan',
            's_emergency_contact'    => 'emergency_contact',
            's_dokumen_upload'       => 'dokumen_upload',
            's_status_history'       => 'status_history',
            's_audit_trail'          => 'audit_trail',
        ];

        foreach ($tables as $from => $to) {
            if ($this->db->tableExists($from) && ! $this->db->tableExists($to)) {
                $this->forge->renameTable($from, $to);
            }
        }
    }

    public function down()
    {
        $tables = [
            'users'                => 's_users',
            'master_cabang'        => 's_master_cabang',
            'master_jenis_usaha'   => 's_master_jenis_usaha',
            'master_jenis_agunan'  => 's_master_jenis_agunan',
            'master_produk_kredit' => 's_master_produk_kredit',
            'parameter_sistem'     => 's_parameter_sistem',
            'debitur'              => 's_debitur',
            'pasangan_debitur'     => 's_pasangan_debitur',
            'pengajuan'            => 's_pengajuan',
            'emergency_contact'    => 's_emergency_contact',
            'dokumen_upload'       => 's_dokumen_upload',
            'status_history'       => 's_status_history',
            'audit_trail'          => 's_audit_trail',
        ];

        foreach ($tables as $from => $to) {
            if ($this->db->tableExists($from) && ! $this->db->tableExists($to)) {
                $this->forge->renameTable($from, $to);
            }
        }
    }
}
