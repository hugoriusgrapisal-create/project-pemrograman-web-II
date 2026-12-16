<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\TokoModel;

class Toko extends BaseController
{
    protected $tokoModel;

    public function __construct()
    {
        $this->tokoModel = new TokoModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Data Toko',
            'toko'  => $this->tokoModel->findAll(),
        ];
        return view('toko/index', $data);
    }

    public function create()
    {
        return view('toko/create', ['title' => 'Tambah Toko']);
    }

    public function store()
    {
        $this->tokoModel->save([
            'id_toko'      => $this->tokoModel->generateId(),
            'nama_toko'    => $this->request->getPost('nama_toko'),
            'alamat_toko'  => $this->request->getPost('alamat_toko'),
            'telpon_toko'  => $this->request->getPost('telpon_toko'),
        ]);
        return redirect()->to('/toko')->with('success', 'Data toko berhasil disimpan');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Toko',
            'toko'  => $this->tokoModel->find($id),
        ];
        return view('toko/edit', $data);
    }

    public function update($id)
    {
        $this->tokoModel->update($id, [
            'nama_toko'    => $this->request->getPost('nama_toko'),
            'alamat_toko'  => $this->request->getPost('alamat_toko'),
            'telpon_toko'  => $this->request->getPost('telpon_toko'),
        ]);
        return redirect()->to('/toko')->with('success', 'Data toko berhasil diupdate');
    }

    public function delete($id)
    {
        try {
            $this->tokoModel->delete($id);
            return redirect()->to('/toko')->with('success', 'Data toko berhasil dihapus');
        } catch (\Throwable $e) {
            return redirect()->to('/toko')->with(
                'error',
                'Toko tidak bisa dihapus karena masih dipakai di transaksi (nota).'
            );
        }
    }
}