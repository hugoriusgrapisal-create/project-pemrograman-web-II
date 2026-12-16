<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\NotaModel;
use App\Models\DetailNotaModel;
use App\Models\TokoModel;
use App\Models\PelangganModel;
use App\Models\KasirModel;
use App\Models\BarangModel;

class Nota extends BaseController
{
    protected $notaModel, $detailModel, $tokoModel, $pelangganModel, $kasirModel, $barangModel;

    public function __construct()
    {
        $this->notaModel      = new NotaModel();
        $this->detailModel    = new DetailNotaModel();
        $this->tokoModel      = new TokoModel();
        $this->pelangganModel = new PelangganModel();
        $this->kasirModel     = new KasirModel();
        $this->barangModel    = new BarangModel();
    }

    // ==================================================
    // LIST NOTA
    // ==================================================
    public function index()
    {
        $id_toko = session()->get('id_toko');
        $role    = session()->get('role');

        if ($role === 'super_admin') {
            $nota  = $this->notaModel->paginateWithRelasi(10);
        } else {
            $nota  = $this->notaModel->paginateByToko($id_toko, 10);
        }
        $pager = $this->notaModel->pager;

        return view('nota/index', [
            'title' => 'Data Nota',
            'nota'  => $nota,
            'pager' => $pager,
        ]);
    }

    // ==================================================
    // FORM BUAT NOTA
    // ==================================================
    public function create()
    {
        $id_toko = session()->get('id_toko');
        $role    = session()->get('role');

        if ($role === 'super_admin') {
            $toko      = $this->tokoModel->findAll();
            $pelanggan = $this->pelangganModel->findAll();
            $kasir     = $this->kasirModel->findAll();
            $barang    = $this->barangModel->where('stok >', 0)->findAll();
        } else {
            $toko      = $this->tokoModel->where('id_toko', $id_toko)->findAll();
            $pelanggan = $this->pelangganModel->getByToko($id_toko);
            $kasir     = $this->kasirModel->getByToko($id_toko);
            $barang    = $this->barangModel->where('id_toko', $id_toko)
                                           ->where('stok >', 0)
                                           ->findAll();
        }

        return view('nota/create', [
            'title'     => 'Buat Nota',
            'no_nota'   => $this->notaModel->generateNoNota(),
            'toko'      => $toko,
            'pelanggan' => $pelanggan,
            'kasir'     => $kasir,
            'barang'    => $barang,
        ]);
    }

    // ==================================================
    // SIMPAN NOTA
    // ==================================================
    public function store()
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $id_toko = session()->get('id_toko');

            if (!$id_toko) {
                throw new \Exception('Session toko tidak valid. Silakan login ulang.');
            }

            $no_nota    = $this->request->getPost('no_nota');
            $barang_ids = $this->request->getPost('id_barang');
            $qtys       = $this->request->getPost('qty');
            $hargas     = $this->request->getPost('harga_satuan');

            $sub_total = 0;
            $details   = [];

            if (is_array($barang_ids)) {
                foreach ($barang_ids as $i => $id_barang) {
                    if (empty($id_barang) || empty($qtys[$i])) continue;

                    $qty   = (int) $qtys[$i];
                    $harga = (float) $hargas[$i];

                    // Cek stok & kepemilikan toko
                    $barang = $this->barangModel->find($id_barang);
                    if (!$barang) {
                        throw new \Exception('Barang tidak ditemukan: ' . $id_barang);
                    }
                    if ($barang['id_toko'] !== $id_toko) {
                        throw new \Exception('Barang "' . $barang['nama_barang'] . '" bukan milik toko Anda.');
                    }
                    if ($barang['stok'] < $qty) {
                        throw new \Exception('Stok barang "' . $barang['nama_barang'] . '" tidak cukup (tersisa ' . $barang['stok'] . ')');
                    }

                    $total = $qty * $harga;
                    $sub_total += $total;
                    $details[] = [
                        'no_nota'   => $no_nota,
                        'id_barang' => $id_barang,
                        'qty'       => $qty,
                        'total'     => $total,
                    ];
                }
            }

            if (empty($details)) {
                throw new \Exception('Minimal tambahkan 1 barang');
            }

            $diskon      = (float) $this->request->getPost('diskon');
            $total_akhir = $sub_total - $diskon;

            $this->notaModel->insert([
                'no_nota'      => $no_nota,
                'tanggal'      => $this->request->getPost('tanggal'),
                'id_toko'      => $id_toko,
                'id_pelanggan' => $this->request->getPost('id_pelanggan'),
                'id_kasir'     => $this->request->getPost('id_kasir'),
                'sub_total'    => $sub_total,
                'diskon'       => $diskon,
                'total_akhir'  => $total_akhir,
            ]);

            foreach ($details as $d) {
                $this->detailModel->insert($d);
                $this->barangModel->kurangiStok($d['id_barang'], $d['qty']);
            }

            $db->transComplete();
            return redirect()->to('/nota/detail/' . $no_nota)->with('success', 'Nota berhasil dibuat');

        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage())->withInput();
        }
    }

    // ==================================================
    // DETAIL NOTA
    // ==================================================
    public function detail($no_nota)
    {
        $nota = $this->notaModel->getDetail($no_nota);
        if (!$nota) {
            return redirect()->to('/nota')->with('error', 'Nota tidak ditemukan');
        }

        // Validasi kepemilikan
        $id_toko = session()->get('id_toko');
        $role    = session()->get('role');
        if ($role !== 'super_admin' && $nota['id_toko'] !== $id_toko) {
            return redirect()->to('/nota')->with('error', 'Anda tidak berhak mengakses nota ini');
        }

        return view('nota/detail', [
            'title'  => 'Detail Nota',
            'nota'   => $nota,
            'detail' => $this->detailModel->getDetailByNota($no_nota),
        ]);
    }

    // ==================================================
    // CETAK STRUK
    // ==================================================
    public function struk($no_nota)
    {
        $nota = $this->notaModel->getDetail($no_nota);
        if (!$nota) {
            return redirect()->to('/nota')->with('error', 'Nota tidak ditemukan');
        }

        // Validasi kepemilikan
        $id_toko = session()->get('id_toko');
        $role    = session()->get('role');
        if ($role !== 'super_admin' && $nota['id_toko'] !== $id_toko) {
            return redirect()->to('/nota')->with('error', 'Anda tidak berhak mencetak nota ini');
        }

        return view('nota/struk', [
            'nota'   => $nota,
            'detail' => $this->detailModel->getDetailByNota($no_nota),
        ]);
    }

    // ==================================================
    // HAPUS NOTA
    // ==================================================
    public function delete($no_nota)
    {
        try {
            $nota = $this->notaModel->find($no_nota);
            if (!$nota) {
                return redirect()->to('/nota')->with('error', 'Nota tidak ditemukan');
            }

            // Validasi kepemilikan
            $id_toko = session()->get('id_toko');
            $role    = session()->get('role');
            if ($role !== 'super_admin' && $nota['id_toko'] !== $id_toko) {
                return redirect()->to('/nota')->with('error', 'Anda tidak berhak menghapus nota ini');
            }

            // Kembalikan stok barang sebelum hapus
            $details = $this->detailModel->where('no_nota', $no_nota)->findAll();
            foreach ($details as $d) {
                $this->barangModel->tambahStok($d['id_barang'], $d['qty']);
            }

            // Hapus nota (detail otomatis via CASCADE)
            $this->notaModel->delete($no_nota);
            return redirect()->to('/nota')->with('success', 'Nota berhasil dihapus & stok dikembalikan');

        } catch (\Throwable $e) {
            return redirect()->to('/nota')->with('error', 'Gagal hapus nota: ' . $e->getMessage());
        }
    }

    // ==================================================
    // EDIT ITEM NOTA
    // ==================================================
    public function editItem($no_nota, $id_barang)
    {
        $nota = $this->notaModel->getDetail($no_nota);
        if (!$nota) {
            return redirect()->to('/nota')->with('error', 'Nota tidak ditemukan');
        }

        // Validasi kepemilikan
        $id_toko = session()->get('id_toko');
        $role    = session()->get('role');
        if ($role !== 'super_admin' && $nota['id_toko'] !== $id_toko) {
            return redirect()->to('/nota')->with('error', 'Anda tidak berhak mengakses nota ini');
        }

        $item = $this->detailModel->getOne($no_nota, $id_barang);
        if (!$item) {
            return redirect()->to('/nota/detail/' . $no_nota)->with('error', 'Item tidak ditemukan');
        }

        $barang = $this->barangModel->find($id_barang);

        return view('nota/edit_item', [
            'title'  => 'Edit Item Nota',
            'item'   => $item,
            'barang' => $barang,
            'nota'   => $nota,
        ]);
    }

    // ==================================================
    // UPDATE ITEM NOTA
    // ==================================================
    public function updateItem($no_nota, $id_barang)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $nota = $this->notaModel->find($no_nota);
            if (!$nota) throw new \Exception('Nota tidak ditemukan');

            // Validasi kepemilikan
            $id_toko = session()->get('id_toko');
            $role    = session()->get('role');
            if ($role !== 'super_admin' && $nota['id_toko'] !== $id_toko) {
                throw new \Exception('Anda tidak berhak mengubah nota ini');
            }

            $qty_baru = (int) $this->request->getPost('qty');
            if ($qty_baru <= 0) throw new \Exception('Qty harus > 0');

            $item   = $this->detailModel->getOne($no_nota, $id_barang);
            $barang = $this->barangModel->find($id_barang);
            if (!$item || !$barang) throw new \Exception('Data tidak ditemukan');

            $selisih = $qty_baru - $item['qty'];

            if ($selisih > 0 && $barang['stok'] < $selisih) {
                throw new \Exception('Stok tidak cukup. Tersisa: ' . $barang['stok']);
            }

            $total_baru = $qty_baru * $barang['harga_satuan'];

            $this->detailModel->where('no_nota', $no_nota)
                              ->where('id_barang', $id_barang)
                              ->set(['qty' => $qty_baru, 'total' => $total_baru])
                              ->update();

            if ($selisih > 0) {
                $this->barangModel->kurangiStok($id_barang, $selisih);
            } elseif ($selisih < 0) {
                $this->barangModel->tambahStok($id_barang, abs($selisih));
            }

            $this->recalcNota($no_nota);

            $db->transComplete();
            return redirect()->to('/nota/detail/' . $no_nota)->with('success', 'Item berhasil diupdate');

        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    // ==================================================
    // HAPUS ITEM NOTA
    // ==================================================
    public function deleteItem($no_nota, $id_barang)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $nota = $this->notaModel->find($no_nota);
            if (!$nota) throw new \Exception('Nota tidak ditemukan');

            // Validasi kepemilikan
            $id_toko = session()->get('id_toko');
            $role    = session()->get('role');
            if ($role !== 'super_admin' && $nota['id_toko'] !== $id_toko) {
                throw new \Exception('Anda tidak berhak menghapus item nota ini');
            }

            $item = $this->detailModel->getOne($no_nota, $id_barang);
            if (!$item) throw new \Exception('Item tidak ditemukan');

            $jumlahItem = count($this->detailModel->where('no_nota', $no_nota)->findAll());
            if ($jumlahItem <= 1) {
                throw new \Exception('Tidak bisa hapus item terakhir. Hapus nota saja.');
            }

            $this->barangModel->tambahStok($id_barang, $item['qty']);
            $this->detailModel->deleteItem($no_nota, $id_barang);
            $this->recalcNota($no_nota);

            $db->transComplete();
            return redirect()->to('/nota/detail/' . $no_nota)->with('success', 'Item berhasil dihapus');

        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->to('/nota/detail/' . $no_nota)->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    // ==================================================
    // HELPER: Recalculate sub_total & total_akhir
    // ==================================================
    private function recalcNota($no_nota)
    {
        $db = \Config\Database::connect();
        $sum = $db->query("SELECT COALESCE(SUM(total),0) AS sub FROM detail_nota WHERE no_nota = ?", [$no_nota])->getRow()->sub;
        $nota = $this->notaModel->find($no_nota);
        if (!$nota) return;

        $total_akhir = $sum - $nota['diskon'];
        $this->notaModel->update($no_nota, [
            'sub_total'   => $sum,
            'total_akhir' => $total_akhir,
        ]);
    }
}