<?php
namespace App\Models;
use CodeIgniter\Model;

class NotaModel extends Model
{
    protected $table = 'nota';
    protected $primaryKey = 'no_nota';
    protected $useAutoIncrement = false;
    protected $returnType = 'array';
    protected $allowedFields = [
        'no_nota', 'tanggal', 'id_toko', 'id_pelanggan', 'id_kasir',
        'sub_total', 'diskon', 'total_akhir'
    ];

    /**
     * Generate No Nota unik global (format: NT{Ymd}{seq})
     * Tetap global agar tidak bentrok antar toko
     */
    public function generateNoNota()
    {
        $prefix = 'NT' . date('Ymd');
        $last = $this->like('no_nota', $prefix, 'after')
                     ->orderBy('no_nota', 'DESC')
                     ->first();
        if (!$last) return $prefix . '001';
        $num = (int) substr($last['no_nota'], -3) + 1;
        return $prefix . str_pad($num, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Ambil semua nota + relasi (untuk super admin)
     */
    public function getNotaWithRelasi()
    {
        return $this->select('nota.*, toko.nama_toko, pelanggan.nama_pelanggan, kasir.nama_kasir')
                    ->join('toko', 'toko.id_toko = nota.id_toko')
                    ->join('pelanggan', 'pelanggan.id_pelanggan = nota.id_pelanggan')
                    ->join('kasir', 'kasir.id_kasir = nota.id_kasir')
                    ->orderBy('nota.tanggal', 'DESC')
                    ->findAll();
    }

    /**
     * Ambil nota by toko (untuk admin toko / kasir)
     */
    public function getByToko($id_toko)
    {
        return $this->select('nota.*, toko.nama_toko, pelanggan.nama_pelanggan, kasir.nama_kasir')
                    ->join('toko', 'toko.id_toko = nota.id_toko')
                    ->join('pelanggan', 'pelanggan.id_pelanggan = nota.id_pelanggan')
                    ->join('kasir', 'kasir.id_kasir = nota.id_kasir')
                    ->where('nota.id_toko', $id_toko)
                    ->orderBy('nota.tanggal', 'DESC')
                    ->findAll();
    }

    /**
     * Detail 1 nota dengan relasi
     */
    public function getDetail($no_nota)
    {
        return $this->select('nota.*, toko.nama_toko, toko.alamat_toko, toko.telpon_toko, pelanggan.nama_pelanggan, kasir.nama_kasir')
                    ->join('toko', 'toko.id_toko = nota.id_toko')
                    ->join('pelanggan', 'pelanggan.id_pelanggan = nota.id_pelanggan')
                    ->join('kasir', 'kasir.id_kasir = nota.id_kasir')
                    ->where('no_nota', $no_nota)
                    ->first();
    }

    /**
     * Pagination untuk super admin (semua)
     */
    public function paginateWithRelasi($perPage = 10)
    {
        return $this->select('nota.*, toko.nama_toko, pelanggan.nama_pelanggan, kasir.nama_kasir')
                    ->join('toko', 'toko.id_toko = nota.id_toko')
                    ->join('pelanggan', 'pelanggan.id_pelanggan = nota.id_pelanggan')
                    ->join('kasir', 'kasir.id_kasir = nota.id_kasir')
                    ->orderBy('nota.tanggal', 'DESC')
                    ->paginate($perPage);
    }

    /**
     * Pagination per toko
     */
    public function paginateByToko($id_toko, $perPage = 10)
    {
        return $this->select('nota.*, toko.nama_toko, pelanggan.nama_pelanggan, kasir.nama_kasir')
                    ->join('toko', 'toko.id_toko = nota.id_toko')
                    ->join('pelanggan', 'pelanggan.id_pelanggan = nota.id_pelanggan')
                    ->join('kasir', 'kasir.id_kasir = nota.id_kasir')
                    ->where('nota.id_toko', $id_toko)
                    ->orderBy('nota.tanggal', 'DESC')
                    ->paginate($perPage);
    }
}