<?php
namespace App\Controllers;
use App\Controllers\BaseController;

class Laporan extends BaseController
{
    public function index()
    {
        return view('laporan/index', [
            'title' => 'Laporan',
            'tgl_awal'  => date('Y-m-01'),
            'tgl_akhir' => date('Y-m-d'),
        ]);
    }

    public function penjualan()
    {
        $tgl_awal  = $this->request->getGet('tgl_awal')  ?? date('Y-m-01');
        $tgl_akhir = $this->request->getGet('tgl_akhir') ?? date('Y-m-d');

        $db = \Config\Database::connect();
        $data = $db->query("
            SELECT n.*, t.nama_toko, p.nama_pelanggan, k.nama_kasir
            FROM nota n
            JOIN toko t      ON t.id_toko = n.id_toko
            JOIN pelanggan p ON p.id_pelanggan = n.id_pelanggan
            JOIN kasir k     ON k.id_kasir = n.id_kasir
            WHERE n.tanggal BETWEEN ? AND ?
            ORDER BY n.tanggal DESC, n.no_nota DESC
        ", [$tgl_awal, $tgl_akhir])->getResultArray();

        $total = $db->query("
            SELECT COALESCE(SUM(total_akhir),0) AS grand, COUNT(*) AS jml
            FROM nota WHERE tanggal BETWEEN ? AND ?
        ", [$tgl_awal, $tgl_akhir])->getRowArray();

        return view('laporan/penjualan', [
            'title'     => 'Laporan Penjualan',
            'tgl_awal'  => $tgl_awal,
            'tgl_akhir' => $tgl_akhir,
            'data'      => $data,
            'total'     => $total,
        ]);
    }

    public function perBarang()
    {
        $tgl_awal  = $this->request->getGet('tgl_awal')  ?? date('Y-m-01');
        $tgl_akhir = $this->request->getGet('tgl_akhir') ?? date('Y-m-d');

        $db = \Config\Database::connect();
        $data = $db->query("
            SELECT b.id_barang, b.nama_barang, b.satuan,
                   SUM(d.qty) AS total_qty,
                   SUM(d.total) AS total_pendapatan
            FROM detail_nota d
            JOIN barang b ON b.id_barang = d.id_barang
            JOIN nota n   ON n.no_nota = d.no_nota
            WHERE n.tanggal BETWEEN ? AND ?
            GROUP BY b.id_barang, b.nama_barang, b.satuan
            ORDER BY total_pendapatan DESC
        ", [$tgl_awal, $tgl_akhir])->getResultArray();

        return view('laporan/per_barang', [
            'title'     => 'Laporan per Barang',
            'tgl_awal'  => $tgl_awal,
            'tgl_akhir' => $tgl_akhir,
            'data'      => $data,
        ]);
    }
}