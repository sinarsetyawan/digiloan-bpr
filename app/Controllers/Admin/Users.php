<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\CabangModel;

class Users extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index(): string
    {
        $keyword = $this->request->getGet('q');
        $builder = $this->userModel
            ->select('s_users.*, s_master_cabang.nama_cabang')
            ->join('s_master_cabang', 's_master_cabang.id = s_users.cabang_id', 'left');

        if (! empty($keyword)) {
            $builder->groupStart()
                    ->like('s_users.username', $keyword)
                    ->orLike('s_users.email', $keyword)
                    ->orLike('s_users.nama_lengkap', $keyword)
                    ->groupEnd();
        }

        $users = $builder->orderBy('s_users.id', 'DESC')->paginate(15);

        return view('admin/users/index', [
            'page_title'    => 'Manajemen User',
            'page_subtitle' => 'Kelola pengguna sistem',
            'users'         => $users,
            'pager'         => $this->userModel->pager,
            'keyword'       => $keyword,
        ]);
    }

    public function create(): string
    {
        return view('admin/users/form', [
            'page_title'    => 'Tambah User',
            'page_subtitle' => 'Buat user baru',
            'user'          => null,
            'cabangs'       => (new CabangModel())->where('is_active', 1)->findAll(),
        ]);
    }

    public function store()
    {
        $rules = [
            'username'     => 'required|min_length[3]|max_length[100]|is_unique[s_users.username]',
            'email'        => 'required|valid_email|is_unique[s_users.email]',
            'password'     => 'required|min_length[6]',
            'nama_lengkap' => 'required|max_length[200]',
            'role'         => 'required|in_list[sales,analis,pimpinan,admin]',
            'cabang_id'    => 'required|integer',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'username'       => $this->request->getPost('username'),
            'email'          => $this->request->getPost('email'),
            'password'       => password_hash($this->request->getPost('password'), PASSWORD_BCRYPT),
            'nama_lengkap'   => $this->request->getPost('nama_lengkap'),
            'role'           => $this->request->getPost('role'),
            'cabang_id'      => $this->request->getPost('cabang_id'),
            'is_active'      => (int) $this->request->getPost('is_active'),
            'is_blacklisted' => 0,
        ];

        $this->userModel->insert($data);
        $newId = $this->userModel->getInsertID();
        audit_log('s_users', $newId, 'create', null, array_diff_key($data, ['password' => true]));

        return redirect()->to('/admin/users')->with('success', 'User berhasil dibuat.');
    }

    public function edit(int $id): string
    {
        $user = $this->userModel->find($id);
        if ($user === null) {
            return redirect()->to('/admin/users')->with('error', 'User tidak ditemukan.');
        }

        return view('admin/users/form', [
            'page_title'    => 'Edit User',
            'page_subtitle' => 'Perbarui data user',
            'user'          => $user,
            'cabangs'       => (new CabangModel())->where('is_active', 1)->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $current = $this->userModel->find($id);
        if ($current === null) {
            return redirect()->to('/admin/users')->with('error', 'User tidak ditemukan.');
        }

        $rules = [
            'email'        => "required|valid_email|is_unique[s_users.email,id,{$id}]",
            'nama_lengkap' => 'required|max_length[200]',
            'role'         => 'required|in_list[sales,analis,pimpinan,admin]',
            'cabang_id'    => 'required|integer',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'email'          => $this->request->getPost('email'),
            'nama_lengkap'   => $this->request->getPost('nama_lengkap'),
            'role'           => $this->request->getPost('role'),
            'cabang_id'      => $this->request->getPost('cabang_id'),
            'is_active'      => (int) $this->request->getPost('is_active'),
            'is_blacklisted' => (int) $this->request->getPost('is_blacklisted'),
        ];

        if (! empty($this->request->getPost('password'))) {
            $data['password'] = password_hash($this->request->getPost('password'), PASSWORD_BCRYPT);
        }

        $this->userModel->update($id, $data);
        audit_log('s_users', $id, 'update', $current, $data);

        return redirect()->to('/admin/users')->with('success', 'User berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        if ($id === (int) session('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Tidak bisa menghapus akun Anda sendiri.');
        }

        $current = $this->userModel->find($id);
        if ($current === null) {
            return redirect()->to('/admin/users')->with('error', 'User tidak ditemukan.');
        }

        $this->userModel->delete($id);
        audit_log('s_users', $id, 'delete', $current, null);

        return redirect()->to('/admin/users')->with('success', 'User berhasil dihapus.');
    }
}
