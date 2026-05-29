<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CabangModel;

class MasterCabang extends BaseController
{
    protected CabangModel $model;

    public function __construct()
    {
        $this->model = new CabangModel();
    }

    public function index(): string
    {
        $rows = $this->model->orderBy('id', 'DESC')->paginate(15);
        return view('admin/master_cabang/index', [
            'page_title'    => 'Master Cabang',
            'page_subtitle' => 'Kelola data cabang BPR',
            'rows'          => $rows,
            'pager'         => $this->model->pager,
        ]);
    }

    public function create(): string
    {
        return view('admin/master_cabang/form', [
            'page_title' => 'Tambah Cabang', 'row' => null,
        ]);
    }

    public function store()
    {
        if (! $this->validate([
            'kode_cabang' => 'required|max_length[10]|is_unique[master_cabang.kode_cabang]',
            'nama_cabang' => 'required|max_length[150]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'kode_cabang' => strtoupper($this->request->getPost('kode_cabang')),
            'nama_cabang' => $this->request->getPost('nama_cabang'),
            'alamat'      => $this->request->getPost('alamat'),
            'is_active'   => (int) $this->request->getPost('is_active'),
        ];
        $this->model->insert($data);
        audit_log('master_cabang', $this->model->getInsertID(), 'create', null, $data);

        return redirect()->to('/admin/master/cabang')->with('success', 'Cabang berhasil dibuat.');
    }

    public function edit(string $hash): string
    {
        $id  = hid_decode($hash);
        $row = $this->model->find($id);
        if ($row === null) return redirect()->to('/admin/master/cabang')->with('error', 'Data tidak ditemukan.');
        return view('admin/master_cabang/form', [
            'page_title' => 'Edit Cabang', 'row' => $row,
        ]);
    }

    public function update(string $hash)
    {
        $id      = hid_decode($hash);
        $current = $this->model->find($id);
        if ($current === null) return redirect()->to('/admin/master/cabang')->with('error', 'Data tidak ditemukan.');

        if (! $this->validate([
            'kode_cabang' => "required|max_length[10]|is_unique[master_cabang.kode_cabang,id,{$id}]",
            'nama_cabang' => 'required|max_length[150]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'kode_cabang' => strtoupper($this->request->getPost('kode_cabang')),
            'nama_cabang' => $this->request->getPost('nama_cabang'),
            'alamat'      => $this->request->getPost('alamat'),
            'is_active'   => (int) $this->request->getPost('is_active'),
        ];
        $this->model->update($id, $data);
        audit_log('master_cabang', $id, 'update', $current, $data);

        return redirect()->to('/admin/master/cabang')->with('success', 'Cabang berhasil diperbarui.');
    }

    public function delete(string $hash)
    {
        $id      = hid_decode($hash);
        $current = $this->model->find($id);
        if ($current === null) return redirect()->to('/admin/master/cabang')->with('error', 'Data tidak ditemukan.');
        $this->model->delete($id);
        audit_log('master_cabang', $id, 'delete', $current, null);
        return redirect()->to('/admin/master/cabang')->with('success', 'Cabang dihapus.');
    }
}
