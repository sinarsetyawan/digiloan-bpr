<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddHubunganDetailToEmergencyContact extends Migration
{
    public function up()
    {
        $this->forge->addColumn('emergency_contact', [
            'hubungan_detail' => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true, 'after' => 'hubungan'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('emergency_contact', 'hubungan_detail');
    }
}
