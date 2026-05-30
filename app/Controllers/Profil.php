<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\CabangModel;

class Profil extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index(): string
    {
        $userId = session('user_id');
        $user   = $this->userModel->find($userId);
        $cabang = (new CabangModel())->find($user['cabang_id'] ?? 0);

        return view('profil/index', [
            'page_title'    => 'Profil Saya',
            'page_subtitle' => 'Kelola informasi akun, password & PIN Anda',
            'user'          => $user,
            'cabang'        => $cabang,
        ]);
    }

    public function update()
    {
        $userId = (int) session('user_id');

        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[200]',
            'email'        => 'required|valid_email',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $current = $this->userModel->find($userId);
        $newData = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'email'        => $this->request->getPost('email'),
        ];

        $this->userModel->skipValidation(true)->update($userId, $newData);
        session()->set([
            'nama_lengkap' => $newData['nama_lengkap'],
            'email'        => $newData['email'],
        ]);

        audit_log('users', $userId, 'update', $current, array_merge($current, $newData));

        return redirect()->to('/profil')->with('success', 'Profil berhasil diperbarui.');
    }

    public function password()
    {
        $userId = (int) session('user_id');

        $rules = [
            'old_password'     => 'required',
            'new_password'     => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/profil')->with('errors', $this->validator->getErrors());
        }

        $user = $this->userModel->find($userId);
        if (! password_verify($this->request->getPost('old_password'), $user['password'])) {
            return redirect()->to('/profil')->with('error', 'Password lama salah.');
        }

        $this->userModel->update($userId, [
            'password' => password_hash($this->request->getPost('new_password'), PASSWORD_BCRYPT),
        ]);

        audit_log('users', $userId, 'update', null, ['password' => 'changed']);

        return redirect()->to('/profil')->with('success', 'Password berhasil diperbarui.');
    }

    public function pin()
    {
        $userId = (int) session('user_id');

        $rules = [
            'new_pin'     => 'required|exact_length[6]|numeric',
            'confirm_pin' => 'required|matches[new_pin]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/profil')->with('errors', $this->validator->getErrors());
        }

        $this->userModel->update($userId, [
            'pin' => password_hash($this->request->getPost('new_pin'), PASSWORD_BCRYPT),
        ]);

        audit_log('users', $userId, 'update', null, ['pin' => 'changed']);

        return redirect()->to('/profil')->with('success', 'PIN berhasil diperbarui.');
    }
}
