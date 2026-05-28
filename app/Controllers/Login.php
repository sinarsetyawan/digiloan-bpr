<?php

namespace App\Controllers;

use App\Models\UserModel;

class Login extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Tampilkan halaman login
     */
    public function index(): string
    {
        // Jika sudah login, redirect ke dashboard
        if (session('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    /**
     * Proses autentikasi
     */
    public function authenticate()
    {
        $rules = [
            'login'    => 'required|min_length[3]',
            'password' => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $login    = $this->request->getPost('login');
        $password = $this->request->getPost('password');

        $user = $this->userModel->findByUsernameOrEmail($login);

        if ($user === null || ! password_verify($password, $user['password'])) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Username/email atau password salah.');
        }

        // Set session
        session()->set([
            'isLoggedIn'   => true,
            'user_id'      => $user['id'],
            'username'     => $user['username'],
            'email'        => $user['email'],
            'nama_lengkap' => $user['nama_lengkap'],
            'role'         => $user['role'],
            'cabang_id'    => $user['cabang_id'] ?? null,
        ]);

        // Update last login
        $this->userModel->updateLastLogin($user['id']);

        return redirect()->to('/dashboard');
    }

    /**
     * Logout
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah berhasil logout.');
    }
}
