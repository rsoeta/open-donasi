<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DonasiPendingModel; // Memanggil model tabel donasi_pending

class Dashboard extends BaseController
{
    public function index()
    {
        // Inisiasi model
        $pendingModel = new DonasiPendingModel();

        // Menghitung jumlah donasi yang statusnya masih 'menunggu'
        $pendingCount = $pendingModel->where('status', 'menunggu')->countAllResults();

        $data = [
            'page_title'    => 'Dashboard Admin - Open Donasi',
            'admin_email'   => session()->get('admin_email'),
            'pending_count' => $pendingCount
        ];

        return view('admin/dashboard', $data);
    }
}
