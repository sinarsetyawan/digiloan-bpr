<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddJenjangToReviewModul extends Migration
{
    /** Jenjang Kantor Pusat yang memiliki set modul review sendiri-sendiri. */
    private array $jenjangLain = ['reviewer', 'pejabat_risk', 'pejabat_bisnis'];

    public function up()
    {
        // 1) Tambah kolom jenjang (default 'admin' untuk modul yang sudah ada)
        $this->forge->addColumn('review_modul', [
            'jenjang' => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'admin', 'after' => 'kode'],
        ]);

        // Pastikan modul lama tertandai jenjang 'admin'
        $this->db->table('review_modul')->where('jenjang', null)->update(['jenjang' => 'admin']);

        // 2) Clone seluruh modul 'admin' (+ itemnya) ke jenjang lain sebagai titik awal
        $now    = date('Y-m-d H:i:s');
        $modul  = $this->db->table('review_modul')->where('jenjang', 'admin')->orderBy('urutan', 'ASC')->get()->getResultArray();

        foreach ($this->jenjangLain as $jenjang) {
            // lewati bila jenjang ini sudah punya modul
            if ($this->db->table('review_modul')->where('jenjang', $jenjang)->countAllResults() > 0) {
                continue;
            }
            foreach ($modul as $m) {
                $this->db->table('review_modul')->insert([
                    'kode'       => $m['kode'],
                    'jenjang'    => $jenjang,
                    'nama'       => $m['nama'],
                    'bobot'      => $m['bobot'],
                    'urutan'     => $m['urutan'],
                    'is_active'  => $m['is_active'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $newModulId = $this->db->insertID();

                $items = $this->db->table('review_checklist_item')->where('modul_id', $m['id'])->orderBy('urutan', 'ASC')->get()->getResultArray();
                foreach ($items as $it) {
                    $this->db->table('review_checklist_item')->insert([
                        'modul_id'   => $newModulId,
                        'teks'       => $it['teks'],
                        'urutan'     => $it['urutan'],
                        'is_active'  => $it['is_active'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    public function down()
    {
        // Hapus item + modul jenjang non-admin, lalu drop kolom
        $modulLain = $this->db->table('review_modul')->whereIn('jenjang', $this->jenjangLain)->get()->getResultArray();
        foreach ($modulLain as $m) {
            $this->db->table('review_checklist_item')->where('modul_id', $m['id'])->delete();
        }
        $this->db->table('review_modul')->whereIn('jenjang', $this->jenjangLain)->delete();

        $this->forge->dropColumn('review_modul', 'jenjang');
    }
}
