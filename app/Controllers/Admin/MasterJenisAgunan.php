<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\JenisAgunanModel;

class MasterJenisAgunan extends BaseController
{
    protected JenisAgunanModel $model;

    public function __construct()
    {
        $this->model = new JenisAgunanModel();
    }

    public function index(): string
    {
        $rows = $this->model->orderBy('id', 'DESC')->paginate(15);
        return view('admin/master_jenis_agunan/index', [
            'page_title'    => 'Master Jenis Agunan',
            'page_subtitle' => 'Kelola daftar jenis agunan/jaminan',
            'rows'          => $rows,
            'pager'         => $this->model->pager,
        ]);
    }

    public function create(): string
    {
        return view('admin/master_jenis_agunan/form', ['page_title' => 'Tambah Jenis Agunan', 'row' => null]);
    }

    public function store()
    {
        if (! $this->validate(['nama' => 'required|max_length[150]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = [
            'nama'      => $this->request->getPost('nama'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'is_active' => (int) $this->request->getPost('is_active'),
        ];
        $this->model->insert($data);
        audit_log('master_jenis_agunan', $this->model->getInsertID(), 'create', null, $data);
        return redirect()->to('/admin/master/jenis-agunan')->with('success', 'Jenis agunan dibuat.');
    }

    public function edit(string $hash): string
    {
        $id  = hid_decode($hash);
        $row = $this->model->find($id);
        if ($row === null) return redirect()->to('/admin/master/jenis-agunan')->with('error', 'Data tidak ditemukan.');
        return view('admin/master_jenis_agunan/form', ['page_title' => 'Edit Jenis Agunan', 'row' => $row]);
    }

    public function update(string $hash)
    {
        $id      = hid_decode($hash);
        $current = $this->model->find($id);
        if ($current === null) return redirect()->to('/admin/master/jenis-agunan')->with('error', 'Data tidak ditemukan.');
        if (! $this->validate(['nama' => 'required|max_length[150]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = [
            'nama'      => $this->request->getPost('nama'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'is_active' => (int) $this->request->getPost('is_active'),
        ];
        $this->model->update($id, $data);
        audit_log('master_jenis_agunan', $id, 'update', $current, $data);
        return redirect()->to('/admin/master/jenis-agunan')->with('success', 'Jenis agunan diperbarui.');
    }

    public function delete(string $hash)
    {
        $id      = hid_decode($hash);
        $current = $this->model->find($id);
        if ($current === null) return redirect()->to('/admin/master/jenis-agunan')->with('error', 'Data tidak ditemukan.');
        $this->model->delete($id);
        audit_log('master_jenis_agunan', $id, 'delete', $current, null);
        return redirect()->to('/admin/master/jenis-agunan')->with('success', 'Jenis agunan dihapus.');
    }
}
