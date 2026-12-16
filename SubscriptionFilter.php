<?php
namespace App\Filters;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use App\Models\SubscriptionModel;

class SubscriptionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Skip kalau belum login
        if (!session()->get('logged_in')) {
            return;
        }

        // Super admin bypass semua cek
        if (session()->get('role') === 'super_admin') {
            return;
        }

        $id_toko = session()->get('id_toko');
        if (!$id_toko) {
            return;
        }

        $subModel = new SubscriptionModel();
        if (!$subModel->isActive($id_toko)) {
            return redirect()->to('/expired');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // tidak perlu
    }
}