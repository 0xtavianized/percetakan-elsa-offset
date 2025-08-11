<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

use App\Models\UserModel;
use App\Models\PelangganModel;
use App\Models\KaryawanModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function loggingin()
    {
        $session = session();
        $userModel = new UserModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $userModel->where('username', $username)->first();
        if ($user) {
            if (password_verify($password, $user['password'])) {
                $session->set([
                    'id_user' => $user['id_user'],
                    'username' => $user['username'],
                    'role' => $user['role'],
                    'logged_in' => true
                ]);

                if ($user['role'] === 'admin') {
                    return redirect()->to('/admin');
                } elseif ($user['role'] === 'superuser') {
                    return redirect()->to('/admin');
                } elseif ($user['role'] === 'pelanggan') {
                    return redirect()->to(base_url());
                }
            } else {
                return redirect()->back()->withInput()->with('error', 'Password salah');
            }
        } else {
            return redirect()->back()->withInput()->with('error', 'Username tidak ditemukan');
        }
    }
    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('login')->with('success', 'Logout berhasil');
    }
}
