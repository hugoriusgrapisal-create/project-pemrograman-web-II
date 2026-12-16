<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\BarangModel;

class Barang extends BaseController
{
    protected $barangModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
    }

    /**
     * List barang — filter by toko (kecuali super admin)
     */
    public function index()
    {
        $id_toko = session()->get('id_toko');
        $role    = session()->get('role');

        if ($role === 'super_admin') {
            $barang = $this->barangModel->orderBy('id_toko', 'ASC')
                                        ->orderBy('nama_barang', 'ASC')
                                        ->findAll();
        } else {
            $barang = $this->barangModel->getByToko($id_toko);
        }

        return view('barang/index', [
            'title'  => 'Data Barang',
            'barang' => $barang,
            'role'   => $role,
        ]);
    }

    public function create()
    {
        return view('barang/create', ['title' => 'Tambah Barang']);
    }

    /**
     * Simpan barang baru — id_toko otomatis dari session
     */
    public function store()
    {
        $id_toko = session()->get('id_toko');

        // Validasi: admin toko/kasir wajib punya id_toko
        if (session()->get('role') !== 'super_admin' && !$id_toko) {
            return redirect()->back()->with('error', 'Session toko tidak valid. Silakan login ulang.');
        }

        $this->barangModel->save([
            'id_barang'    => $this->barangModel->generateId($id_toko),
            'id_toko'      => $id_toko,
            'nama_barang'  => $this->request->getPost('nama_barang'),
            'satuan'       => $this->request->getPost('satuan'),
            'harga_satuan' => $this->request->getPost('harga_satuan'),
            'stok'         => (int) $this->request->getPost('stok'),
        ]);
        return redirect()->to('/barang')->with('success', 'Data barang berhasil disimpan');
    }

    public function edit($id)
    {
        $barang = $this->barangModel->find($id);
        if (!$barang) {
            return redirect()->to('/barang')->with('error', 'Barang tidak ditemukan');
        }

        // Validasi kepemilikan toko
        $id_toko = session()->get('id_toko');
        $role    = session()->get('role');
        if ($role !== 'super_admin' && $barang['id_toko'] !== $id_toko) {
            return redirect()->to('/barang')->with('error', 'Anda tidak berhak mengakses barang ini');
        }

        return view('barang/edit', [
            'title'  => 'Edit Barang',
            'barang' => $barang,
        ]);
    }

    public function update($id)
    {
        $barang = $this->barangModel->find($id);
        if (!$barang) {
            return redirect()->to('/barang')->with('error', 'Barang tidak ditemukan');
        }

        // Validasi kepemilikan toko
        $id_toko = session()->get('id_toko');
        $role    = session()->get('role');
        if ($role !== 'super_admin' && $barang['id_toko'] !== $id_toko) {
            return redirect()->to('/barang')->with('error', 'Anda tidak berhak mengubah barang ini');
        }

        $this->barangModel->update($id, [
            'nama_barang'  => $this->request->getPost('nama_barang'),
            'satuan'       => $this->request->getPost('satuan'),
            'harga_satuan' => $this->request->getPost('harga_satuan'),
            'stok'         => (int) $this->request->getPost('stok'),
        ]);
        return redirect()->to('/barang')->with('success', 'Data barang berhasil diupdate');
    }

    public function delete($id)
    {
        $barang = $this->barangModel->find($id);
        if (!$barang) {
            return redirect()->to('/barang')->with('error', 'Barang tidak ditemukan');
        }

        // Validasi kepemilikan toko
        $id_toko = session()->get('id_toko');
        $role    = session()->get('role');
        if ($role !== 'super_admin' && $barang['id_toko'] !== $id_toko) {
            return redirect()->to('/barang')->with('error', 'Anda tidak berhak menghapus barang ini');
        }

        try {
            $this->barangModel->delete($id);
            return redirect()->to('/barang')->with('success', 'Data barang berhasil dihapus');
        } catch (\Throwable $e) {
            return redirect()->to('/barang')->with('error', 'Barang tidak bisa dihapus karena masih dipakai di detail transaksi.');
        }
    }
}