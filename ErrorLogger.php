<?php
namespace App\Libraries;

use App\Models\ErrorLogModel;

class ErrorLogger
{
    public static function log(\Throwable $e, string $severity = 'high')
    {
        try {
            $session = session();
            $request = \Config\Services::request();

            $model = new ErrorLogModel();
            $model->logError([
                'id_toko'      => $session->get('id_toko'),
                'id_user'      => $session->get('id_user'),
                'username'     => $session->get('username'),
                'error_type'   => get_class($e),
                'error_message'=> $e->getMessage(),
                'error_file'   => $e->getFile(),
                'error_line'   => $e->getLine(),
                'error_trace'  => $e->getTraceAsString(),
                'url'          => current_url(),
                'ip_address'   => $request->getIPAddress(),
                'user_agent'   => $request->getUserAgent()->getAgentString(),
                'severity'     => $severity,
            ]);
        } catch (\Throwable $t) {
            // Kalau logger sendiri error, jangan sampai crash
            log_message('critical', 'ErrorLogger gagal: ' . $t->getMessage());
        }
    }
}