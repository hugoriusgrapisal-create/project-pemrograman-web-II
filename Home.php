<?php
namespace App\Controllers;
use App\Controllers\BaseController;

class Home extends BaseController
{
    public function index()
    {
        // Jika sudah login → redirect ke dashboard sesuai role
        if (session()->get('logged_in')) {
            if (session()->get('role') === 'super_admin') {
                return redirect()->to('/super/dashboard');
            }
            return redirect()->to('/dashboard');
        }

        // Jika belum login → tampilkan landing page
        return view('landing');
    }
}