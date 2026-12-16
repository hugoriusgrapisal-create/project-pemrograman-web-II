<?php
namespace App\Controllers;
use App\Controllers\BaseController;
use App\Models\BarangModel;
use App\Models\PelangganModel;
use App\Models\KasirModel;
use App\Models\NotaModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $id_toko = session()->get('id_toko');
        $role = session()->get('role');

        // Cek: super_admin harus pakai /super/dashboard
        if ($role === 'super_admin') {
            return redirect()->to('/super/dashboard');
        }

        $db = \Config\Database::connect();
        $barangModel    = new BarangModel();
        $pelangganModel = new PelangganModel();
        $kasirModel     = new KasirModel();
        $notaModel      = new NotaModel();

        // === ISOLASI DATA: filter by id_toko ===
        $totalBarang    = $db->query("SELECT COUNT(*) AS c FROM barang WHERE id_toko = ?", [$id_toko])->getRow()->c;
        $totalPelanggan = $db->query("SELECT COUNT(*) AS c FROM pelanggan WHERE id_toko = ?", [$id_toko])->getRow()->c;
        $totalKasir     = $db->query("SELECT COUNT(*) AS c FROM kasir WHERE id_toko = ?", [$id_toko])->getRow()->c;
        $totalNota      = $db->query("SELECT COUNT(*) AS c FROM nota WHERE id_toko = ?", [$id_toko])->getRow()->c;

        // Nota terbaru (filter by toko)
        $notaTerbaru = $db->query("
            SELECT n.*, t.nama_toko, p.nama_pelanggan, k.nama_kasir
            FROM nota n
            JOIN toko t ON t.id_toko = n.id_toko
            JOIN pelanggan p ON p.id_pelanggan = n.id_pelanggan
            JOIN kasir k ON k.id_kasir = n.id_kasir
            WHERE n.id_toko = ?
            ORDER BY n.tanggal DESC
            LIMIT 5
        ", [$id_toko])->getResultArray();

        // Grafik 7 hari
        $grafik = $db->query("
            SELECT tanggal, COUNT(*) AS jumlah_nota, COALESCE(SUM(total_akhir),0) AS total
            FROM nota
            WHERE id_toko = ? AND tanggal >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
            GROUP BY tanggal
            ORDER BY tanggal ASC
        ", [$id_toko])->getResultArray();

        $chartLabels = [];
        $chartData   = [];
        for ($i = 6; $i >= 0; $i--) {
            $tgl = date('Y-m-d', strtotime("-$i day"));
            $chartLabels[] = date('d/m', strtotime($tgl));
            $found = array_values(array_filter($grafik, fn($g) => $g['tanggal'] === $tgl));
            $chartData[] = $found ? (float) $found[0]['total'] : 0;
        }

        return view('dashboard', [
            'title'           => 'Dashboard',
            'total_barang'    => $totalBarang,
            'total_pelanggan' => $totalPelanggan,
            'total_kasir'     => $totalKasir,
            'total_nota'      => $totalNota,
            'nota_terbaru'    => $notaTerbaru,
            'chartLabels'     => $chartLabels,
            'chartData'       => $chartData,
        ]);
    }
}