<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class Pengaturan extends BaseController
{
    protected $settingModel;

    public function __construct()
    {
        $this->settingModel = new SettingModel();
    }

    public function index()
    {
        $data = [
            'page_title' => 'Pengaturan Aplikasi',
            'settings'   => $this->settingModel->getAsArray(),
            'active_tab' => session()->getFlashdata('active_tab') ?? 'umum'
        ];

        return view('admin/pengaturan/index', $data);
    }

    public function save()
    {
        $tab = $this->request->getPost('tab');

        if ($tab === 'umum') {
            // Simpan data teks konfigurasi umum
            $this->settingModel->setKeyValue('site_name', trim($this->request->getPost('site_name')));
            $this->settingModel->setKeyValue('site_contact', trim($this->request->getPost('site_contact')));
            $this->settingModel->setKeyValue('site_bank', trim($this->request->getPost('site_bank')));
            $this->settingModel->setKeyValue('site_owner', trim($this->request->getPost('site_owner')));
            $this->settingModel->setKeyValue('site_city', trim($this->request->getPost('site_city')));

            // Handle Upload Logo Baru
            $logoFile = $this->request->getFile('site_logo');
            if ($logoFile && $logoFile->isValid() && !$logoFile->hasMoved()) {

                // Ambil info logo lama untuk dihapus agar tidak menimbun sampah file
                $currentSettings = $this->settingModel->getAsArray();
                $oldLogo = $currentSettings['site_logo'] ?? '';

                if (!empty($oldLogo) && file_exists(FCPATH . $oldLogo) && strpos($oldLogo, 'logo_') !== false) {
                    unlink(FCPATH . $oldLogo);
                }

                // Simpan logo baru ke public/assets/images/
                $newName = 'logo_' . time() . '.' . $logoFile->getExtension();
                $logoFile->move(FCPATH . 'assets/images', $newName);

                $this->settingModel->setKeyValue('site_logo', 'assets/images/' . $newName);
            }

            // PERBAIKAN DI BARIS INI: Ganti withFlashdata menjadi with saja
            return redirect()->to(base_url('admin/pengaturan'))
                ->with('success', 'Pengaturan umum berhasil diperbarui!')
                ->with('active_tab', 'umum');
        }

        if ($tab === 'whatsapp') {
            // Simpan data konfigurasi WhatsApp Gateway
            $this->settingModel->setKeyValue('wa_vendor', trim($this->request->getPost('wa_vendor')));
            $this->settingModel->setKeyValue('wa_api_url', trim($this->request->getPost('wa_api_url')));
            $this->settingModel->setKeyValue('wa_session', trim($this->request->getPost('wa_session'))); // BARIS BARU

            $this->settingModel->setKeyValue('wa_api_key', trim($this->request->getPost('wa_api_key')));
            $this->settingModel->setKeyValue('wa_device_id', trim($this->request->getPost('wa_device_id')));
            $this->settingModel->setKeyValue('wa_admin_number', trim($this->request->getPost('wa_admin_number')));
            $this->settingModel->setKeyValue('wa_msg_received', trim($this->request->getPost('wa_msg_received')));
            $this->settingModel->setKeyValue('wa_msg_approved', trim($this->request->getPost('wa_msg_approved')));
            $this->settingModel->setKeyValue('wa_msg_rejected', trim($this->request->getPost('wa_msg_rejected')));

            return redirect()->to(base_url('admin/pengaturan'))
                ->with('success', 'Konfigurasi WhatsApp Gateway berhasil disimpan!')
                ->with('active_tab', 'whatsapp');
        }

        return redirect()->to(base_url('admin/pengaturan'));
    }

    // Endpoint AJAX Uji Kirim WhatsApp Asli
    public function testNotification()
    {
        $json = $this->request->getJSON();
        $targetNumber = $json->number ?? '';

        if (empty($targetNumber)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Nomor tujuan tidak boleh kosong.']);
        }

        $settings = $this->settingModel->getAsArray();
        $vendor   = $settings['wa_vendor'] ?? 'alatwa';
        $apiKey   = $settings['wa_api_key'] ?? '';
        $deviceId = $settings['wa_device_id'] ?? '';
        $apiUrl   = rtrim($settings['wa_api_url'] ?? '', '/');

        // Pengecekan dasar berdasarkan vendor
        if ($vendor === 'waha' && empty($apiUrl)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Endpoint URL WAHA belum diatur.']);
        }
        if (($vendor === 'alatwa' || $vendor === 'fonnte') && empty($apiKey)) {
            return $this->response->setJSON(['success' => false, 'message' => 'API Key belum diatur.']);
        }

        $message = "Test koneksi WhatsApp Open-Donasi ({$vendor}) ✔\nWaktu: " . date("Y-m-d H:i:s");
        $client  = \Config\Services::curlrequest();

        try {
            if ($vendor === 'alatwa') {
                // ==========================================
                // 1. LOGIKA API ALATWA
                // ==========================================
                $response = $client->post('https://api.alatwa.com/send/text', [
                    'headers' => ['Authorization' => $apiKey, 'Content-Type' => 'application/json'],
                    'json'    => ['device_id' => $deviceId, 'to' => $targetNumber, 'message' => $message],
                    'http_errors' => false
                ]);
                $body = json_decode($response->getBody(), true);
                if ($response->getStatusCode() < 300 && in_array($body['status'] ?? '', ['ok', 'success'])) {
                    return $this->response->setJSON(['success' => true, 'message' => 'Berhasil (AlatWA).']);
                }
                return $this->response->setJSON(['success' => false, 'message' => 'Gagal AlatWA: ' . ($body['message'] ?? 'Unknown Error')]);
            } elseif ($vendor === 'fonnte') {
                // ==========================================
                // 2. LOGIKA API FONNTE
                // ==========================================
                $response = $client->post('https://api.fonnte.com/send', [
                    'headers' => ['Authorization' => $apiKey],
                    'form_params' => ['target' => $targetNumber, 'message' => $message],
                    'http_errors' => false
                ]);
                $body = json_decode($response->getBody(), true);
                if ($response->getStatusCode() < 300 && ($body['status'] ?? false) === true) {
                    return $this->response->setJSON(['success' => true, 'message' => 'Berhasil (Fonnte).']);
                }
                return $this->response->setJSON(['success' => false, 'message' => 'Gagal Fonnte: ' . ($body['reason'] ?? 'Unknown Error')]);
            } elseif ($vendor === 'waha') {
                // ==========================================
                // 3. LOGIKA API WAHA PLUS CLOUD (DYNAMIC)
                // ==========================================
                $sessionActive = $settings['wa_session'] ?? 'default'; // Mengambil nama session dinamis

                // Normalisasi nomor tujuan agar kompatibel dengan WAHA (@c.us)
                $wahaNumber = $targetNumber;
                if (strpos($wahaNumber, '@') === false) {
                    $wahaNumber = $wahaNumber . '@c.us';
                }

                $response = $client->post($apiUrl . '/api/sendText', [
                    'headers' => [
                        'Content-Type' => 'application/json',
                        'X-Api-Key'    => $apiKey
                    ],
                    'json' => [
                        'session' => $sessionActive, // Menggunakan variabel session dinamis
                        'chatId'  => $wahaNumber,
                        'text'    => $message
                    ],
                    'http_errors' => false
                ]);

                $statusCode = $response->getStatusCode();
                if ($statusCode >= 200 && $statusCode < 300) {
                    return $this->response->setJSON(['success' => true, 'message' => "Berhasil menggunakan session '{$sessionActive}'."]);
                }
                return $this->response->setJSON(['success' => false, 'message' => "Gagal WAHA. HTTP Code: {$statusCode}"]);
            }
        } catch (\Exception $e) {
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal koneksi ke API: ' . $e->getMessage()]);
        }
    }
}
