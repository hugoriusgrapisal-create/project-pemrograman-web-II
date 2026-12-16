<?php
namespace App\Models;
use CodeIgniter\Model;

class KasirModel extends Model
{
    protected $table = 'kasir';
    protected $primaryKey = 'id_kasir';
    protected $useAutoIncrement = false;
    protected $returnType = 'array';
    protected $allowedFields = ['id_kasir', 'id_toko', 'nama_kasir'];

    /**
     * Generate ID per toko (format: K{toko}001)
     * Contoh: T01 → K01001
     */
    public function generateId($id_toko = null)
    {
        if (!$id_toko) {
            $last = $this->orderBy('id_kasir', 'DESC')->first();
            if (!$last) return 'KS001';
            $num = (int) substr($last['id_kasir'], 2) + 1;
            return 'KS' . str_pad($num, 3, '0', STR_PAD_LEFT);
        }

        $prefix = 'K' . substr($id_toko, 1);  // T01 → K01

        $last = $this->where('id_toko', $id_toko)
                     ->like('id_kasir', $prefix, 'after')
                     ->orderBy('id_kasir', 'DESC')
                     ->first();

        if (!$last) {
            return $prefix . '001';
        }

        $num = (int) substr($last['id_kasir'], strlen($prefix)) + 1;
        return $prefix . str_pad($num, 3, '0', STR_PAD_LEFT);
    }

    public function getByToko($id_toko)
    {
        return $this->where('id_toko', $id_toko)
                    ->orderBy('nama_kasir', 'ASC')
                    ->findAll();
    }

    public function isKasirMilikToko($id_kasir, $id_toko)
    {
        $k = $this->find($id_kasir);
        return $k && $k['id_toko'] === $id_toko;
    }
}