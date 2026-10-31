<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixDecimalPrecisionColumns extends Migration
{
    public function up()
    {
        // CI4 forge modifyColumn di PostgreSQL generate ADD COLUMN (bug),
        // gunakan raw SQL ALTER COLUMN ... TYPE untuk mengubah precision.
        // Sintaks ini spesifik Postgres — di-guard supaya migrasi tetap bisa jalan di
        // SQLite (dipakai DB group 'tests'), yang tidak mendukung ALTER COLUMN ... TYPE.
        if ($this->db->DBDriver !== 'Postgre') {
            return;
        }
        $this->db->query('ALTER TABLE detail_agunan_tanah ALTER COLUMN rasio_ltv TYPE DECIMAL(10,2)');
        $this->db->query('ALTER TABLE analisa_keuangan ALTER COLUMN idir TYPE DECIMAL(8,2)');
    }

    public function down()
    {
        if ($this->db->DBDriver !== 'Postgre') {
            return;
        }
        $this->db->query('ALTER TABLE detail_agunan_tanah ALTER COLUMN rasio_ltv TYPE DECIMAL(5,2)');
        $this->db->query('ALTER TABLE analisa_keuangan ALTER COLUMN idir TYPE DECIMAL(5,2)');
    }
}
