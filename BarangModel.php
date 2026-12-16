<?php
namespace App\Models;
use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';
    protected $useAutoIncrement = false;
    protected $returnType = 'array';
    protected $allowedFields = ['id_barang', 'id_toko', 'nama_barang', 'satuan', 'harga_satuan', 'stok'];

    /**
     * Generate ID otomatis per toko (format: B{toko}001)
     * Contoh: B01001, B02001, dst.
     */
    public function generateId($id_toko = null)
    {
        if (!$id_toko) {
            // Fallback: hitung global (untuk super admin / migrasi)
            $last = $this->orderBy('id_barang', 'DESC')->first();
            if (!$last) return 'BR001';
            $num = (int) substr($last['id_barang'], 2) + 1;
            return 'BR' . str_pad($num, 3, '0', STR_PAD_LEFT);
        }

        // Format per toko: B{toko tanpa T} + 3 digit
        // Contoh: id_toko=T01 → prefix "B01", ID jadi "B01001"
        $prefix = 'B' . substr($id_toko, 1);  // T01 → B01

        $last = $this->where('id_toko', $id_toko)
                     ->like('id_barang', $prefix, 'after')
                     ->orderBy('id_barang', 'DESC')
                     ->first();

        if (!$last) {
            return $prefix . '001';
        }

        $num = (int) substr($last['id_barang'], strlen($prefix)) + 1;
        return $prefix . str_pad($num, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Ambil semua barang berdasarkan toko
     */
    public function getByToko($id_toko)
    {
        return $this->where('id_toko', $id_toko)
                    ->orderBy('nama_barang', 'ASC')
                    ->findAll();
    }

    /**
     * Kurangi stok (dengan validasi)
     * Return true jika berhasil, false jika stok kurang
     */
    public function kurangiStok($id_barang, $qty)
    {
        $this->db->query(
            "UPDATE barang SET stok = stok - ? WHERE id_barang = ? AND stok >= ?",
            [$qty, $id_barang, $qty]
        );
        return $this->db->affectedRows() > 0;
    }

    /**
     * Tambah stok (misal saat hapus nota/edit qty)
     */
    public function tambahStok($id_barang, $qty)
    {
        $this->db->query(
            "UPDATE barang SET stok = stok + ? WHERE id_barang = ?",
            [$qty, $id_barang]
        );
    }

    /**
     * Cek apakah barang milik toko tertentu
     */
    public function isBarangMilikToko($id_barang, $id_toko)
    {
        $barang = $this->find($id_barang);
        return $barang && $barang['id_toko'] === $id_toko;
    }
}