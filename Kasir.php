<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\KasirModel;

class Kasir extends BaseController
{
    protected $kasirModel;

    public function __construct()
    {
        $this->kasirModel = new KasirModel();
    }

    public function index()
    {
        $id_toko = session()->get('id_toko');
        $role    = session()->get('role');

        if ($role === 'super_admin') {
            $kasir = $this->kasirModel->orderBy('id_toko', 'ASC')
                                      ->orderBy('nama_kasir', 'ASC')
                                      ->findAll();
        } else {
            $kasir = $this->kasirModel->getByToko($id_toko);
        }

        return view('kasir/index', [
            'title' => 'Data Kasir',
            'kasir' => $kasir,
            'role'  => $role,
        ]);
    }

    public function create()
    {
        return view('kasir/create', ['title' => 'Tambah Kasir']);
    }

    public function store()
    {
        $id_toko = session()->get('id_toko');

        if (session()->get('role') !== 'super_admin' && !$id_toko) {
            return redirect()->back()->with('error', 'Session toko tidak valid. Silakan login ulang.');
        }

        $this->kasirModel->save([
            'id_kasir'   => $this->kasirModel->generateId($id_toko),
            'id_toko'    => $id_toko,
            'nama_kasir' => $this->request->getPost('nama_kasir'),
        ]);
        return redirect()->to('/kasir')->with('success', 'Data kasir berhasil disimpan');
    }

    public function edit($id)
    {
        $kasir = $this->kasirModel->find($id);
        if (!$kasir) {
            return redirect()->to('/kasir')->with('error', 'Kasir tidak ditemukan');
        }

        $id_toko = session()->get('id_toko');
        $role    = session()->get('role');
        if ($role !== 'super_admin' && $kasir['id_toko'] !== $id_toko) {
            return redirect()->to('/kasir')->with('error', 'Anda tidak berhak mengakses kasir ini');
        }

        return view('kasir/edit', [
            'title' => 'Edit Kasir',
            'kasir' => $kasir,
        ]);
    }

    public function update($id)
    {
        $kasir = $this->kasirModel->find($id);
        if (!$kasir) {
            return redirect()->to('/kasir')->with('error', 'Kasir tidak ditemukan');
        }

        $id_toko = session()->get('id_toko');
        $role    = session()->get('role');
        if ($role !== 'super_admin' && $kasir['id_toko'] !== $id_toko) {
            return redirect()->to('/kasir')->with('error', 'Anda tidak berhak mengubah kasir ini');
        }

        $this->kasirModel->update($id, [
            'nama_kasir' => $this->request->getPost('nama_kasir'),
        ]);
        return redirect()->to('/kasir')->with('success', 'Data kasir berhasil diupdate');
    }

    public function delete($id)
    {
        $kasir = $this->kasirModel->find($id);
        if (!$kasir) {
            return redirect()->to('/kasir')->with('error', 'Kasir tidak ditemukan');
        }

        $id_toko = session()->get('id_toko');
        $role    = session()->get('role');
        if ($role !== 'super_admin' && $kasir['id_toko'] !== $id_toko) {
            return redirect()->to('/kasir')->with('error', 'Anda tidak berhak menghapus kasir ini');
        }

        try {
            $this->kasirModel->delete($id);
            return redirect()->to('/kasir')->with('success', 'Data kasir berhasil dihapus');
        } catch (\Throwable $e) {
            return redirect()->to('/kasir')->with('error', 'Kasir tidak bisa dihapus karena masih punya transaksi.');
        }
    }
}