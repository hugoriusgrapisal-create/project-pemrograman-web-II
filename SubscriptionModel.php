<?php
namespace App\Models;
use CodeIgniter\Model;

class SubscriptionModel extends Model
{
    protected $table = 'subscriptions';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id_toko', 'paket', 'tanggal_mulai', 'tanggal_berakhir',
        'harga', 'status', 'catatan'
    ];

    public function getByToko($id_toko)
    {
        return $this->where('id_toko', $id_toko)
                    ->orderBy('tanggal_berakhir', 'DESC')
                    ->first();
    }

    public function isActive($id_toko)
    {
        $sub = $this->getByToko($id_toko);
        if (!$sub) return false;
        if ($sub['status'] !== 'aktif') return false;
        return strtotime($sub['tanggal_berakhir']) >= strtotime(date('Y-m-d'));
    }

    public function daysRemaining($id_toko)
    {
        $sub = $this->getByToko($id_toko);
        if (!$sub) return 0;
        $diff = strtotime($sub['tanggal_berakhir']) - strtotime(date('Y-m-d'));
        return (int) floor($diff / 86400);
    }

    public function getExpiring($days = 7)
    {
        $db = \Config\Database::connect();
        return $db->table('subscriptions s')
                  ->select('s.*, t.nama_toko')
                  ->join('toko t', 't.id_toko = s.id_toko')
                  ->where('s.status', 'aktif')
                  ->where('s.tanggal_berakhir <=', date('Y-m-d', strtotime("+{$days} days")))
                  ->where('s.tanggal_berakhir >=', date('Y-m-d'))
                  ->orderBy('s.tanggal_berakhir', 'ASC')
                  ->get()->getResultArray();
    }

    public function extend($id_toko, $months = 3, $paket = 'basic', $harga = 100000)
    {
        $sub = $this->getByToko($id_toko);
        $start = $sub ? max($sub['tanggal_berakhir'], date('Y-m-d')) : date('Y-m-d');
        
        $newEnd = date('Y-m-d', strtotime($start . " +{$months} months"));
        
        if ($sub) {
            return $this->update($sub['id'], [
                'paket'            => $paket,
                'tanggal_mulai'    => date('Y-m-d'),
                'tanggal_berakhir' => $newEnd,
                'harga'            => $harga,
                'status'           => 'aktif',
            ]);
        }
        
        return $this->insert([
            'id_toko'          => $id_toko,
            'paket'            => $paket,
            'tanggal_mulai'    => date('Y-m-d'),
            'tanggal_berakhir' => $newEnd,
            'harga'            => $harga,
            'status'           => 'aktif',
        ]);
    }
}