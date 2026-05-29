<?php

namespace App\Controllers;

use App\Models\DonasiPostModel;
use App\Models\SettingModel;

class Home extends BaseController
{
    public function index(): string
    {
        // Memuat helper bawaan CI4 yang dibutuhkan di View (misal: word_limiter)
        helper(['text', 'url']);

        $donasiModel  = new DonasiPostModel();
        $settingModel = new SettingModel();

        // 1. Ambil data donasi aktif hasil join aggregasi
        $data['donasi'] = $donasiModel->getActiveDonations();

        // 2. Ambil data settings dinamis dari database
        $settings = $settingModel->getAsArray();

        // 3. Petakan ke variabel view dengan nilai default (fallback jika database kosong)
        $data['site_name']    = $settings['site_name'] ?? 'Open Donasi';
        $data['site_logo']    = $settings['site_logo'] ?? 'assets/images/logo.png';
        $data['site_contact'] = $settings['site_contact'] ?? 'info@example.com';
        $data['site_bank']    = $settings['site_bank'] ?? 'Bank BCA - 1234567890';
        $data['site_owner']   = $settings['site_owner'] ?? 'Komunitas Sahabat';

        // Meta tags untuk open graph (share WhatsApp / Sosmed)
        $data['page_title']   = $data['site_name'];
        $data['page_desc']    = 'Program Donasi Online Resmi';
        $data['meta_image']   = base_url($data['site_logo']);

        return view('home/index', $data);
    }

    // Fungsi untuk Halaman Tentang Kami
    public function tentang()
    {
        $settingModel = new SettingModel();
        $settings     = $settingModel->getAsArray();

        $data = [
            'page_title' => 'Tentang Kami - ' . ($settings['site_name'] ?? 'Open Donasi'),
        ];

        return view('home/tentang', $data);
    }
}
