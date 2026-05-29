<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LoginLogModel;

class LogKeamanan extends BaseController
{
    public function index()
    {
        $logModel = new LoginLogModel();

        // Ambil 100 data log terbaru, urutkan dari yang paling baru
        $logs = $logModel->orderBy('created_at', 'DESC')->findAll(100);

        $data = [
            'page_title' => 'Log Aktivitas Keamanan',
            'logs'       => $logs
        ];

        return view('admin/log_keamanan/index', $data);
    }
}
