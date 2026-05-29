<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DonasiPendingModel;
use App\Models\SettingModel;

class Konfirmasi extends BaseController
{
    protected $pendingModel;
    protected $settingModel;
    protected $db;

    public function __construct()
    {
        $this->pendingModel = new DonasiPendingModel();
        $this->settingModel = new SettingModel();
        $this->db           = \Config\Database::connect();
    }

    // Tampilkan daftar donasi pending
    public function index()
    {
        $data = [
            'page_title' => 'Konfirmasi Donasi Masuk',
            // Ambil data pending gabung dengan judul program kampanye donasi
            'pending'    => $this->pendingModel->select('donasi_pending.*, donasi_post.judul as nama_program')
                ->join('donasi_post', 'donasi_pending.id_donasi = donasi_post.id', 'left')
                ->orderBy('donasi_pending.id', 'DESC')
                ->findAll()
        ];

        return view('admin/konfirmasi/index', $data);
    }

    // Proses Terima atau Tolak Donasi
    public function proses($id, $aksi)
    {
        $pending = $this->pendingModel->find($id);
        if (!$pending) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data donasi tidak ditemukan.']);
        }

        // Ambil info nama program untuk kebutuhan isi template WA
        $program = $this->db->table('donasi_post')->where('id', $pending['id_donasi'])->get()->getRowArray();
        $programName = $program['judul'] ?? 'Program Donasi';

        $settings = $this->settingModel->getAsArray();
        $siteName = $settings['site_name'] ?? 'Open Donasi';

        if ($aksi === 'terima') {
            // Cek duplikasi mencegah double klik / double input data transaksi
            $check = $this->db->table('donasi_transaksi')->where('nama_donatur', $pending['nama_donatur'])->where('jumlah', $pending['jumlah'])->where('id_donasi', $pending['id_donasi'])->get()->getRowArray();

            if (!$check) {
                // 1. Masukkan data ke tabel resmi donasi_transaksi
                $this->db->table('donasi_transaksi')->insert([
                    'id_donasi'         => $pending['id_donasi'],
                    'nama_donatur'      => $pending['nama_donatur'],
                    'jumlah'            => $pending['jumlah'],
                    'metode'            => $pending['metode'] ?? 'transfer',
                    'tanggal_transaksi' => date('Y-m-d H:i:s')
                ]);
            }

            // 2. Update status di donasi_pending menjadi diterima
            $this->pendingModel->update($id, [
                'status'             => 'diterima',
                'tanggal_verifikasi' => date('Y-m-d H:i:s')
            ]);

            // 3. Trigger Notifikasi WhatsApp Sukses
            $templateRaw = $settings['wa_msg_approved'] ?? "Terima kasih {{nama}}, donasi Anda sebesar {{nominal}} untuk program {{program}} telah terverifikasi.";

            // Bersihkan HTML menjadi teks WA
            $templateBersih = $this->htmlToWhatsApp($templateRaw);

            // Ganti semua placeholder sesuai template lama Kang Rian
            $pesanFinal = strtr($templateBersih, [
                '{{site_name}}'    => $siteName,
                '{{nama}}'         => $pending['nama_donatur'],
                '{{program}}'      => $programName,
                '{{nominal}}'      => 'Rp ' . number_format($pending['jumlah'], 0, ',', '.'),
                '{{jumlah}}'       => 'Rp ' . number_format($pending['jumlah'], 0, ',', '.'), // Tambahan dari template lama
                '{{type}}'         => ucfirst($pending['type'] ?? 'Transfer'),
                '{{nilai_barang}}' => 'Rp 0', // Sesuaikan jika ada kalkulasi barang
                '{{total}}'        => 'Rp ' . number_format($pending['jumlah'], 0, ',', '.')
            ]);

            $this->sendWhatsAppNotification($pending['wa'], $pesanFinal, $settings);

            return $this->response->setJSON(['success' => true, 'message' => 'Donasi berhasil diterima dan laporan diperbarui!']);
        }

        if ($aksi === 'tolak') {
            // 1. Update status menjadi ditolak
            $this->pendingModel->update($id, [
                'status'             => 'ditolak',
                'tanggal_verifikasi' => date('Y-m-d H:i:s')
            ]);

            // 2. Trigger Notifikasi WhatsApp Gagal/Ditolak
            $templateRaw = $settings['wa_msg_rejected'] ?? "Mohon maaf {{nama}}, konfirmasi donasi Anda untuk {{program}} tidak dapat kami verifikasi.";

            // Bersihkan HTML menjadi teks WA
            $templateBersih = $this->htmlToWhatsApp($templateRaw);

            // Ganti semua placeholder sesuai template lama Kang Rian
            $pesanFinal = strtr($templateBersih, [
                '{{site_name}}'    => $siteName,
                '{{nama}}'         => $pending['nama_donatur'],
                '{{program}}'      => $programName,
                '{{nominal}}'      => 'Rp ' . number_format($pending['jumlah'], 0, ',', '.'),
                '{{jumlah}}'       => 'Rp ' . number_format($pending['jumlah'], 0, ',', '.'), // Tambahan dari template lama
                '{{type}}'         => ucfirst($pending['type'] ?? 'Transfer'),
                '{{nilai_barang}}' => 'Rp 0', // Sesuaikan jika ada kalkulasi barang
                '{{total}}'        => 'Rp ' . number_format($pending['jumlah'], 0, ',', '.')
            ]);

            $this->sendWhatsAppNotification($pending['wa'], $pesanFinal, $settings);

            return $this->response->setJSON(['success' => true, 'message' => 'Konfirmasi donasi telah ditolak.']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Aksi tidak valid.']);
    }

    // Fungsi internal Router Pengiriman WA Multi-Vendor dinamis hasil integrasi kemarin
}
