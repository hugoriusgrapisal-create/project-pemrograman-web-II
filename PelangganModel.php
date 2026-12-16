<?php
namespace App\Models;
use CodeIgniter\Model;

class PelangganModel extends Model
{
    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';
    protected $useAutoIncrement = false;
    protected $returnType = 'array';
    protected $allowedFields = ['id_pelanggan', 'id_toko', 'nama_pelanggan'];

    /**
     * Generate ID per toko (format: P{toko}001)
     * Contoh: T01 → P01001
     */
    public function generateId($id_toko = null)
    {
        if (!$id_toko) {
            $last = $this->orderBy('id_pelanggan', 'DESC')->first();
            if (!$last) return 'PL001';
            $num = (int) substr($last['id_pelanggan'], 2) + 1;
            return 'PL' . str_pad($num, 3, '0', STR_PAD_LEFT);
        }

        $prefix = 'P' . substr($id_toko, 1);  // T01 → P01

        $last = $this->where('id_toko', $id_toko)
                     ->like('id_pelanggan', $prefix, 'after')
                     ->orderBy('id_pelanggan', 'DESC')
                     ->first();

        if (!$last) {
            return $prefix . '001';
        }

        $num = (int) substr($last['id_pelanggan'], strlen($prefix)) + 1;
        return $prefix . str_pad($num, 3, '0', STR_PAD_LEFT);
    }

    public function getByToko($id_toko)
    {
        return $this->where('id_toko', $id_toko)
                    ->orderBy('nama_pelanggan', 'ASC')
                    ->findAll();
    }

    public function isPelangganMilikToko($id_pelanggan, $id_toko)
    {
        $p = $this->find($id_pelanggan);
        return $p && $p['id_toko'] === $id_toko;
    }
}