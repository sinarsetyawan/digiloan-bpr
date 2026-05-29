<?php

namespace App\Controllers\Sales;

use App\Controllers\BaseController;
use App\Models\DebiturModel;
use App\Models\DebiturHistoryModel;
use App\Models\PasanganDebiturModel;
use App\Models\JenisUsahaModel;

class Pipeline extends BaseController
{
    protected DebiturModel $debiturModel;
    protected PasanganDebiturModel $pasanganModel;

    public function __construct()
    {
        $this->debiturModel  = new DebiturModel();
        $this->pasanganModel = new PasanganDebiturModel();
    }

    public function index(): string
    {
        $keyword = $this->request->getGet('q');
        $rows    = $this->debiturModel->searchPaginate($keyword, 15);

        return view('sales/pipeline/index', [
            'page_title'    => 'Sales Pipeline',
            'page_subtitle' => 'Data calon debitur (pra-prospek)',
            'rows'          => $rows,
            'pager'         => $this->debiturModel->pager,
            'keyword'       => $keyword,
        ]);
    }

    public function create(): string
    {
        return view('sales/pipeline/form', [
            'page_title'  => 'Tambah Debitur',
            'debitur'     => null,
            'pasangan'    => [],
            'jenisUsaha'  => (new JenisUsahaModel())->where('is_active', 1)->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->debiturModel->getValidationRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->extractDebiturFromRequest();
        $data['created_by'] = session('user_id');

        $this->debiturModel->insert($data);
        $debiturId = $this->debiturModel->getInsertID();

        $this->savePasangan($debiturId);

        (new DebiturHistoryModel())->saveSnapshot($debiturId, $data, 'created', (int) session('user_id'));
        audit_log('debitur', $debiturId, 'create', null, $data);

        return redirect()->to('/sales/pipeline')->with('success', 'Debitur berhasil ditambahkan.');
    }

    public function edit(string $hash)
    {
        $id      = hid_decode($hash);
        $debitur = $this->debiturModel->find($id);
        if ($debitur === null) {
            return redirect()->to('/sales/pipeline')->with('error', 'Debitur tidak ditemukan.');
        }

        return view('sales/pipeline/form', [
            'page_title' => 'Edit Debitur',
            'debitur'    => $debitur,
            'pasangan'   => $this->pasanganModel->where('debitur_id', $id)->findAll(),
            'jenisUsaha' => (new JenisUsahaModel())->where('is_active', 1)->orderBy('nama', 'ASC')->findAll(),
        ]);
    }

    public function update(string $hash)
    {
        $id      = hid_decode($hash);
        $current = $this->debiturModel->find($id);
        if ($current === null) {
            return redirect()->to('/sales/pipeline')->with('error', 'Debitur tidak ditemukan.');
        }

        $rules = $this->debiturModel->getValidationRules();
        $rules['nik'] = "required|exact_length[16]|is_unique[debitur.nik,id,{$id}]";

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->extractDebiturFromRequest();
        $this->debiturModel->skipValidation(true)->update($id, $data);

        $this->pasanganModel->where('debitur_id', $id)->delete();
        $this->savePasangan($id);

        (new DebiturHistoryModel())->saveSnapshot($id, $data, 'updated', (int) session('user_id'));
        audit_log('debitur', $id, 'update', $current, $data);

        return redirect()->to('/sales/pipeline')->with('success', 'Debitur berhasil diperbarui.');
    }

    public function view(string $hash)
    {
        $id      = hid_decode($hash);
        $debitur = $this->debiturModel->findWithPasangan($id);
        if ($debitur === null) {
            return redirect()->to('/sales/pipeline')->with('error', 'Debitur tidak ditemukan.');
        }

        $jenisUsaha = null;
        if (! empty($debitur['jenis_usaha_id'])) {
            $jenisUsaha = (new JenisUsahaModel())->find($debitur['jenis_usaha_id']);
        }

        $pengajuan = (new \App\Models\PengajuanModel())
            ->where('debitur_id', $id)
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('sales/pipeline/view', [
            'page_title' => 'Detail Debitur',
            'debitur'    => $debitur,
            'jenisUsaha' => $jenisUsaha,
            'pengajuan'  => $pengajuan,
        ]);
    }

    public function delete(string $hash)
    {
        $id      = hid_decode($hash);
        $current = $this->debiturModel->find($id);
        if ($current === null) {
            return redirect()->to('/sales/pipeline')->with('error', 'Debitur tidak ditemukan.');
        }
        $this->debiturModel->delete($id);
        audit_log('debitur', $id, 'delete', $current, null);
        return redirect()->to('/sales/pipeline')->with('success', 'Debitur dihapus.');
    }

    private function extractDebiturFromRequest(): array
    {
        return [
            'nik'                   => $this->request->getPost('nik'),
            'no_kk'                 => $this->request->getPost('no_kk'),
            'nama_lengkap'          => $this->request->getPost('nama_lengkap'),
            'alamat'                => $this->request->getPost('alamat'),
            'no_telp'               => $this->request->getPost('no_telp'),
            'no_hp'                 => $this->request->getPost('no_hp'),
            'jenis_kelamin'         => $this->request->getPost('jenis_kelamin'),
            'status_perkawinan'     => $this->request->getPost('status_perkawinan'),
            'tempat_lahir'          => $this->request->getPost('tempat_lahir'),
            'tanggal_lahir'         => $this->request->getPost('tanggal_lahir'),
            'pendidikan'            => $this->request->getPost('pendidikan'),
            'nama_ibu'              => $this->request->getPost('nama_ibu'),
            'status_tempat_tinggal' => $this->request->getPost('status_tempat_tinggal'),
            'jenis_usaha_id'        => $this->request->getPost('jenis_usaha_id') ?: null,
            'jenis_usaha_text'      => $this->request->getPost('jenis_usaha_text'),
            'alamat_usaha'          => $this->request->getPost('alamat_usaha'),
        ];
    }

    private function savePasangan(int $debiturId): void
    {
        $pasanganList = $this->request->getPost('pasangan') ?? [];
        $count        = 0;
        foreach ($pasanganList as $p) {
            if ($count >= 2) break;
            if (empty($p['nama'])) continue;
            $this->pasanganModel->insert([
                'debitur_id'    => $debiturId,
                'nama'          => $p['nama'],
                'nik_pasangan'  => $p['nik_pasangan'] ?? null,
                'tempat_lahir'  => $p['tempat_lahir'] ?? null,
                'tanggal_lahir' => ! empty($p['tanggal_lahir']) ? $p['tanggal_lahir'] : null,
                'alamat'        => $p['alamat'] ?? null,
                'no_hp'         => $p['no_hp'] ?? null,
            ]);
            $count++;
        }
    }
}
