<?php
namespace App\Models;
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id_user';
    protected $allowedFields = ['username', 'password', 'nama', 'role', 'id_toko'];
    protected $useTimestamps = false;

    /**
     * Cari user berdasarkan username (untuk login)
     */
    public function findByUsername($username)
    {
        return $this->where('username', $username)->first();
    }

    /**
     * Ambil semua user berdasarkan toko (kecuali super_admin)
     */
    public function getUserByToko($id_toko)
    {
        return $this->where('id_toko', $id_toko)
                    ->where('role !=', 'super_admin')
                    ->findAll();
    }

    /**
     * Cek apakah username sudah dipakai
     */
    public function isUsernameExists($username, $exceptId = null)
    {
        $builder = $this->where('username', $username);
        if ($exceptId) {
            $builder->where('id_user !=', $exceptId);
        }
        return $builder->countAllResults() > 0;
    }

    /**
     * Hitung user per toko
     */
    public function countByToko($id_toko)
    {
        return $this->where('id_toko', $id_toko)
                    ->where('role !=', 'super_admin')
                    ->countAllResults();
    }
}