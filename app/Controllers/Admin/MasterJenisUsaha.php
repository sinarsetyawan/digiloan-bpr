<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\JenisUsahaModel;

class MasterJenisUsaha extends BaseController
{
    protected JenisUsahaModel $model;

    public function __construct()
    {
        $this->model = new JenisUsahaModel();
    }

    public function index(): string
    {
        $rows = $this->model->orderBy('id', 'DESC')->paginate(15);
        return view('admin/master_jenis_usaha/index', [
            'page_title'    => 'Master Jenis Usaha',
            'page_subtitle' => 'Kelola daftar jenis usaha debitur',
            'rows'          => $rows,
            'pager'         => $this->model->pager,
        ]);
    }

    public function create(): string
    {
        return view('admin/master_jenis_usaha/form', ['page_title' => 'Tambah Jenis Usaha', 'row' => null]);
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
        audit_log('master_jenis_usaha', $this->model->getInsertID(), 'create', null, $data);
        return redirect()->to('/admin/master/jenis-usaha')->with('success', 'Jenis usaha berhasil dibuat.');
    }

    public function edit(string $hash): string
    {
        $id  = hid_decode($hash);
        $row = $this->model->find($id);
        if ($row === null) return redirect()->to('/admin/master/jenis-usaha')->with('error', 'Data tidak ditemukan.');
        return view('admin/master_jenis_usaha/form', ['page_title' => 'Edit Jenis Usaha', 'row' => $row]);
    }

    public function update(string $hash)
    {
        $id      = hid_decode($hash);
        $current = $this->model->find($id);
        if ($current === null) return redirect()->to('/admin/master/jenis-usaha')->with('error', 'Data tidak ditemukan.');
        if (! $this->validate(['nama' => 'required|max_length[150]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = [
            'nama'      => $this->request->getPost('nama'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'is_active' => (int) $this->request->getPost('is_active'),
        ];
        $this->model->update($id, $data);
        audit_log('master_jenis_usaha', $id, 'update', $current, $data);
        return redirect()->to('/admin/master/jenis-usaha')->with('success', 'Jenis usaha diperbarui.');
    }

    public function delete(string $hash)
    {
        $id      = hid_decode($hash);
        $current = $this->model->find($id);
        if ($current === null) return redirect()->to('/admin/master/jenis-usaha')->with('error', 'Data tidak ditemukan.');
        $this->model->delete($id);
        audit_log('master_jenis_usaha', $id, 'delete', $current, null);
        return redirect()->to('/admin/master/jenis-usaha')->with('success', 'Jenis usaha dihapus.');
    }
}
