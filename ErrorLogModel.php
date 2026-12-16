<?php
namespace App\Models;
use CodeIgniter\Model;

class ErrorLogModel extends Model
{
    protected $table = 'error_logs';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'id_toko', 'id_user', 'username', 'error_type', 'error_message',
        'error_file', 'error_line', 'error_trace', 'url', 'ip_address',
        'user_agent', 'severity', 'is_resolved', 'resolved_at', 'resolved_by'
    ];

    public function logError($data)
    {
        return $this->insert($data);
    }

    public function getRecent($limit = 50)
    {
        return $this->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    public function getByToko($id_toko, $limit = 50)
    {
        return $this->where('id_toko', $id_toko)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    public function getUnresolvedCount()
    {
        return $this->where('is_resolved', 0)->countAllResults();
    }

    public function getUnresolvedCountByToko($id_toko)
    {
        return $this->where('id_toko', $id_toko)
                    ->where('is_resolved', 0)
                    ->countAllResults();
    }

    public function markResolved($id, $userId)
    {
        return $this->update($id, [
            'is_resolved' => 1,
            'resolved_at' => date('Y-m-d H:i:s'),
            'resolved_by' => $userId,
        ]);
    }
}