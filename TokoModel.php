<?php
namespace App\Models;
use CodeIgniter\Model;

class TokoModel extends Model
{
    protected $table = 'toko';
    protected $primaryKey = 'id_toko';
    protected $useAutoIncrement = false;
    protected $returnType = 'array';
    protected $allowedFields = ['id_toko', 'nama_toko', 'alamat_toko', 'telpon_toko'];

    public function generateId()
    {
        $last = $this->orderBy('id_toko', 'DESC')->first();
        if (!$last) return 'TK001';
        $num = (int) substr($last['id_toko'], 2) + 1;
        return 'TK' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
}