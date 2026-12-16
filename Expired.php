<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\SubscriptionModel;

class Expired extends BaseController
{
    public function index()
    {
        $id_toko = session()->get('id_toko');
        $subModel = new SubscriptionModel();
        $sub = $subModel->getByToko($id_toko);

        // Kalau super admin, redirect ke dashboard
        if (session()->get('role') === 'super_admin') {
            return redirect()->to('/super/dashboard');
        }

        // Kalau ternyata masih aktif, balik ke dashboard
        if ($sub && $subModel->isActive($id_toko)) {
            return redirect()->to('/dashboard');
        }

        return view('expired', [
            'title' => 'Masa Kontrak Habis',
            'sub'   => $sub,
        ]);
    }
}