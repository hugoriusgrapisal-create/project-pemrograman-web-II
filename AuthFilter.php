<?php
namespace App\Filters;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // ============================================================
        // 1. WHITELIST: route yang selalu boleh diakses tanpa login
        // ============================================================
        $currentPath = trim($request->getUri()->getPath(), '/');

        // Jika akses halaman login atau proses login → jangan redirect
        if ($currentPath === 'login' || $currentPath === 'auth/attempt') {
            return;
        }

        // ============================================================
        // 2. CEK LOGIN: jika belum login → redirect ke /login
        // ============================================================
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        // ============================================================
        // 3. CEK ROLE: jika filter minta role tertentu
        // ============================================================
        $role = session()->get('role');

        if (!empty($arguments)) {
            if (!in_array($role, $arguments)) {
                // Redirect ke dashboard sesuai role
                if ($role === 'super_admin') {
                    return redirect()->to('/super/dashboard')->with('error', 'Akses ditolak');
                }
                return redirect()->to('/dashboard')->with('error', 'Akses ditolak');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak perlu aksi apapun
    }
}