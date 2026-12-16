<?php
namespace App\Models;
use CodeIgniter\Model;

class DetailNotaModel extends Model
{
    protected $table = 'detail_nota';
    protected $primaryKey = 'no_nota';
    protected $useAutoIncrement = false;
    protected $returnType = 'array';
    protected $allowedFields = ['no_nota', 'id_barang', 'qty', 'total'];

    public function getDetailByNota($no_nota)
    {
        return $this->select('detail_nota.*, barang.nama_barang, barang.satuan, barang.harga_satuan')
                    ->join('barang', 'barang.id_barang = detail_nota.id_barang')
                    ->where('no_nota', $no_nota)
                    ->findAll();
    }

    public function getOne($no_nota, $id_barang)
    {
        return $this->where('no_nota', $no_nota)
                    ->where('id_barang', $id_barang)
                    ->first();
    }

    public function deleteItem($no_nota, $id_barang)
    {
        return $this->where('no_nota', $no_nota)
                    ->where('id_barang', $id_barang)
                    ->delete();
    }
}