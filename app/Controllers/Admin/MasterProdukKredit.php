<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProdukKreditModel;

class MasterProdukKredit extends BaseController
{
    protected ProdukKreditModel $model;

    public function __construct()
    {
        $this->model = new ProdukKreditModel();
    }

    public function index(): string
    {
        $rows = $this->model->orderBy('id', 'DESC')->paginate(15);
        return view('admin/master_produk_kredit/index', [
            'page_title'    => 'Master Produk Kredit',
            'page_subtitle' => 'Kelola produk/skema kredit',
            'rows'          => $rows,
            'pager'         => $this->model->pager,
        ]);
    }

    public function create(): string
    {
        return view('admin/master_produk_kredit/form', ['page_title' => 'Tambah Produk Kredit', 'row' => null]);
    }

    public function store()
    {
        if (! $this->validate([
            'kode' => 'required|max_length[20]|is_unique[master_produk_kredit.kode]',
            'nama' => 'required|max_length[150]',
            'bunga_default_tahun' => 'required|decimal',
            'tenor_max_bulan'     => 'required|integer',
            'plafond_max'         => 'required|integer',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'kode'                => strtoupper($this->request->getPost('kode')),
            'nama'                => $this->request->getPost('nama'),
            'bunga_default_tahun' => $this->request->getPost('bunga_default_tahun'),
            'tenor_max_bulan'     => (int) $this->request->getPost('tenor_max_bulan'),
            'plafond_max'         => (int) $this->request->getPost('plafond_max'),
            'is_active'           => (int) $this->request->getPost('is_active'),
        ];
        $this->model->insert($data);
        audit_log('master_produk_kredit', $this->model->getInsertID(), 'create', null, $data);
        return redirect()->to('/admin/master/produk-kredit')->with('success', 'Produk kredit dibuat.');
    }

    public function edit(string $hash): string
    {
        $id  = hid_decode($hash);
        $row = $this->model->find($id);
        if ($row === null) return redirect()->to('/admin/master/produk-kredit')->with('error', 'Data tidak ditemukan.');
        return view('admin/master_produk_kredit/form', ['page_title' => 'Edit Produk Kredit', 'row' => $row]);
    }

    public function update(string $hash)
    {
        $id      = hid_decode($hash);
        $current = $this->model->find($id);
        if ($current === null) return redirect()->to('/admin/master/produk-kredit')->with('error', 'Data tidak ditemukan.');
        if (! $this->validate([
            'kode' => "required|max_length[20]|is_unique[master_produk_kredit.kode,id,{$id}]",
            'nama' => 'required|max_length[150]',
            'bunga_default_tahun' => 'required|decimal',
            'tenor_max_bulan'     => 'required|integer',
            'plafond_max'         => 'required|integer',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = [
            'id'                  => $id,
            'kode'                => strtoupper($this->request->getPost('kode')),
            'nama'                => $this->request->getPost('nama'),
            'bunga_default_tahun' => $this->request->getPost('bunga_default_tahun'),
            'tenor_max_bulan'     => (int) $this->request->getPost('tenor_max_bulan'),
            'plafond_max'         => (int) $this->request->getPost('plafond_max'),
            'is_active'           => (int) $this->request->getPost('is_active'),
        ];
        $this->model->update($id, $data);
        audit_log('master_produk_kredit', $id, 'update', $current, $data);
        return redirect()->to('/admin/master/produk-kredit')->with('success', 'Produk kredit diperbarui.');
    }

    public function delete(string $hash)
    {
        $id      = hid_decode($hash);
        $current = $this->model->find($id);
        if ($current === null) return redirect()->to('/admin/master/produk-kredit')->with('error', 'Data tidak ditemukan.');
        $this->model->delete($id);
        audit_log('master_produk_kredit', $id, 'delete', $current, null);
        return redirect()->to('/admin/master/produk-kredit')->with('success', 'Produk kredit dihapus.');
    }
}
