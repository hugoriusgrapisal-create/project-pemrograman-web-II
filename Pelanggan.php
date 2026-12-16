<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\PelangganModel;

class Pelanggan extends BaseController
{
    protected $pelangganModel;

    public function __construct()
    {
        $this->pelangganModel = new PelangganModel();
    }

    public function index()
    {
        $id_toko = session()->get('id_toko');
        $role    = session()->get('role');

        if ($role === 'super_admin') {
            $pelanggan = $this->pelangganModel->orderBy('id_toko', 'ASC')
                                              ->orderBy('nama_pelanggan', 'ASC')
                                              ->findAll();
        } else {
            $pelanggan = $this->pelangganModel->getByToko($id_toko);
        }

        return view('pelanggan/index', [
            'title'     => 'Data Pelanggan',
            'pelanggan' => $pelanggan,
            'role'      => $role,
        ]);
    }

    public function create()
    {
        return view('pelanggan/create', ['title' => 'Tambah Pelanggan']);
    }

    public function store()
    {
        $id_toko = session()->get('id_toko');

        if (session()->get('role') !== 'super_admin' && !$id_toko) {
            return redirect()->back()->with('error', 'Session toko tidak valid. Silakan login ulang.');
        }

        $this->pelangganModel->save([
            'id_pelanggan'   => $this->pelangganModel->generateId($id_toko),
            'id_toko'        => $id_toko,
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
        ]);
        return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil disimpan');
    }

    public function edit($id)
    {
        $pelanggan = $this->pelangganModel->find($id);
        if (!$pelanggan) {
            return redirect()->to('/pelanggan')->with('error', 'Pelanggan tidak ditemukan');
        }

        $id_toko = session()->get('id_toko');
        $role    = session()->get('role');
        if ($role !== 'super_admin' && $pelanggan['id_toko'] !== $id_toko) {
            return redirect()->to('/pelanggan')->with('error', 'Anda tidak berhak mengakses pelanggan ini');
        }

        return view('pelanggan/edit', [
            'title'     => 'Edit Pelanggan',
            'pelanggan' => $pelanggan,
        ]);
    }

    public function update($id)
    {
        $pelanggan = $this->pelangganModel->find($id);
        if (!$pelanggan) {
            return redirect()->to('/pelanggan')->with('error', 'Pelanggan tidak ditemukan');
        }

        $id_toko = session()->get('id_toko');
        $role    = session()->get('role');
        if ($role !== 'super_admin' && $pelanggan['id_toko'] !== $id_toko) {
            return redirect()->to('/pelanggan')->with('error', 'Anda tidak berhak mengubah pelanggan ini');
        }

        $this->pelangganModel->update($id, [
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
        ]);
        return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil diupdate');
    }

    public function delete($id)
    {
        $pelanggan = $this->pelangganModel->find($id);
        if (!$pelanggan) {
            return redirect()->to('/pelanggan')->with('error', 'Pelanggan tidak ditemukan');
        }

        $id_toko = session()->get('id_toko');
        $role    = session()->get('role');
        if ($role !== 'super_admin' && $pelanggan['id_toko'] !== $id_toko) {
            return redirect()->to('/pelanggan')->with('error', 'Anda tidak berhak menghapus pelanggan ini');
        }

        try {
            $this->pelangganModel->delete($id);
            return redirect()->to('/pelanggan')->with('success', 'Data pelanggan berhasil dihapus');
        } catch (\Throwable $e) {
            return redirect()->to('/pelanggan')->with('error', 'Pelanggan tidak bisa dihapus karena masih punya transaksi.');
        }
    }
}