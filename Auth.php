<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\TokoModel;

class Auth extends BaseController
{
    public function login()
    {
        // Jika sudah login → redirect ke dashboard sesuai role
        if (session()->get('logged_in')) {
            if (session()->get('role') === 'super_admin') {
                return redirect()->to('/super/dashboard');
            }
            return redirect()->to('/dashboard');
        }

        return view('auth/login', ['title' => 'Login']);
    }

    public function attempt()
    {
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->findByUsername($username);

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()->with('error', 'Username atau password salah');
        }

        // Set session
        $sessionData = [
            'logged_in' => true,
            'id_user'   => $user['id_user'],
            'username'  => $user['username'],
            'nama_user' => $user['nama'],
            'role'      => $user['role'],
            'id_toko'   => $user['id_toko'],
        ];

        // Ambil nama toko (untuk admin_toko/kasir)
        if (!empty($user['id_toko'])) {
            $tokoModel = new TokoModel();
            $toko = $tokoModel->find($user['id_toko']);
            $sessionData['nama_toko'] = $toko['nama_toko'] ?? '';
        }

        session()->set($sessionData);

        // Redirect sesuai role
        if ($user['role'] === 'super_admin') {
            return redirect()->to('/super/dashboard')->with('success', 'Selamat datang, Super Admin');
        }
        return redirect()->to('/dashboard')->with('success', 'Selamat datang, ' . $user['nama']);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Berhasil logout');
    }
}