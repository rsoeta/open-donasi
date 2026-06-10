<?php

namespace App\Controllers;

use App\Models\AdminModel;

class Auth extends BaseController
{
    public function index()
    {
        // Jika sudah login, langsung arahkan ke dashboard
        if (session()->has('admin')) {
            return redirect()->to(base_url('admin/dashboard'));
        }

        $data = [
            'page_title' => 'Login Admin - ' . ($this->global_settings['site_name'] ?? 'Open Donasi')
        ];

        return view('auth/login', $data);
    }

    public function process()
    {
        $ipAddress = $this->request->getIPAddress();

        // =================================================================
        // 1. RATE LIMITING (Throttler) - Mencegah Brute Force
        // =================================================================
        $throttler = service('throttler');

        // Batasi maksimal 5 percobaan login per menit dari IP yang sama
        if ($throttler->check(md5($ipAddress), 5, 60) === false) {
            return redirect()->back()->with('error', 'Terlalu banyak percobaan login. Silakan tunggu 1 menit.');
        }

        // =================================================================
        // 2. CLOUDFLARE TURNSTILE - Mencegah Bot
        // =================================================================
        $isTurnstileEnabled = env('TURNSTILE_ENABLED'); // Cukup check boolean langsung

        if ($isTurnstileEnabled) {
            $cfResponse = $this->request->getPost('cf-turnstile-response');

            $client = \Config\Services::curlrequest();
            $response = $client->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'form_params' => [
                    'secret'   => env('TURNSTILE_SECRET_KEY'), // <--- Ganti dengan Nama Key di .env
                    'response' => $cfResponse,
                    'remoteip' => $ipAddress
                ],
                'http_errors' => false
            ]);

            $result = json_decode($response->getBody());

            if (!$result->success) {
                return redirect()->back()->with('error', 'Verifikasi keamanan gagal (Bot Terdeteksi).');
            }
        }

        // =================================================================
        // 3. PERSIAPAN DATA LOGGING & VALIDASI DATABASE
        // =================================================================
        $adminModel = new AdminModel();
        $logModel   = new \App\Models\LoginLogModel(); // Model CCTV kita

        $email      = $this->request->getPost('email');
        $password   = $this->request->getPost('password');
        $userAgent  = $this->request->getUserAgent()->getAgentString();

        $user = $adminModel->where('email', $email)->first();

        // =================================================================
        // 4. EKSEKUSI PENGECEKAN DAN PENCATATAN JEJAK (CCTV)
        // =================================================================
        if ($user && password_verify($password, $user['password'])) {

            // CATAT JEJAK: Login Sukses
            $logModel->insert([
                'email_attempt' => $email,
                'ip_address'    => $ipAddress,
                'user_agent'    => $userAgent,
                'status'        => 'success'
            ]);

            // Keamanan: Regenerasi session ID setelah login
            session()->regenerate();

            // Set session agar sistem tahu admin sedang aktif
            session()->set([
                'admin_id'    => $user['id'],
                'admin_email' => $user['email'],
                'admin'       => true,
                'isLoggedIn'  => true
            ]);

            return redirect()->to(base_url('admin/dashboard'))->with('success', 'Selamat datang kembali, Admin!');
        }

        // CATAT JEJAK: Login Gagal
        $logModel->insert([
            'email_attempt' => $email,
            'ip_address'    => $ipAddress,
            'user_agent'    => $userAgent,
            'status'        => 'failed'
        ]);

        return redirect()->back()->with('error', 'Email atau Password salah.');
    }

    public function logout()
    {
        // Hapus semua data session
        session()->destroy();

        // Redirect ke login dengan pesan sukses
        return redirect()->to(base_url('login'))->with('success', 'Anda berhasil logout.');
    }
}
