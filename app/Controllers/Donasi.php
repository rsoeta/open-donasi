<?php

namespace App\Controllers;

use App\Models\DonasiPostModel;
use App\Models\DonasiPendingModel;
use App\Models\SettingModel;

class Donasi extends BaseController
{
    public function detail($id)
    {
        helper(['form', 'url']);
        $donasiModel  = new DonasiPostModel();
        $settingModel = new SettingModel();

        $detail = $donasiModel->getDonationDetail($id);
        if (!$detail) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Program donasi tidak ditemukan.");
        }

        $settings = $settingModel->getAsArray();
        $data = [
            'detail'       => $detail,
            'site_name'    => $settings['site_name'] ?? 'Open Donasi',
            'site_logo'    => $settings['site_logo'] ?? 'assets/images/logo.png',
            'site_contact' => $settings['site_contact'] ?? 'info@example.com',
            'site_bank'    => $settings['site_bank'] ?? 'Bank BCA - 1234567890',
            'site_owner'   => $settings['site_owner'] ?? 'Komunitas Sahabat',
            'page_title'   => $detail['judul'],
            'page_desc'    => substr(strip_tags($detail['deskripsi']), 0, 150)
        ];

        return view('donasi/detail', $data);
    }

    public function submit($id)
    {
        $donasiModel = new DonasiPostModel();
        $detail = $donasiModel->find($id);
        if (!$detail) {
            return redirect()->back()->with('error', 'Program donasi tidak valid.');
        }

        // Validasi input form & file gambar bukti transfer
        $validation = $this->validate([
            'nama_donatur' => 'required|min_length[3]',
            'jumlah'       => 'required|numeric',
            'bukti'        => 'uploaded[bukti]|max_size[bukti,2048]|is_image[bukti]'
        ]);

        if (!$validation) {
            return redirect()->back()->withInput()->with('error', 'Mohon periksa kembali inputan Anda. Pastikan file bukti transfer berupa gambar dan maksimal 2MB.');
        }

        $buktiFile = $this->request->getFile('bukti');
        if ($buktiFile->isValid() && !$buktiFile->hasMoved()) {
            // Beri nama acak yang aman untuk mencegah eksekusi file script berbahaya
            $newName = time() . '_' . $buktiFile->getRandomName();

            // Pindahkan ke folder public/uploads/bukti/
            $buktiFile->move(FCPATH . 'uploads/bukti', $newName);

            $pendingModel = new DonasiPendingModel();
            $pendingModel->save([
                'id_donasi'    => $id,
                'nama_donatur' => $this->request->getPost('nama_donatur'),
                'wa'           => $this->request->getPost('wa'),
                'jumlah'       => $this->request->getPost('jumlah'),
                'catatan'      => $this->request->getPost('catatan'),
                'bukti'        => $newName,
                'status'       => 'menunggu',
                'type'         => 'transfer'
            ]);

            // ========================================================
            // BLOK BARU: KIRIM NOTIFIKASI KE WHATSAPP ADMIN
            // ========================================================
            $settingModel = new \App\Models\SettingModel();
            $settings = $settingModel->getAsArray();
            $adminWa = $settings['wa_admin_number'] ?? '';

            if (!empty($adminWa)) {
                $db = \Config\Database::connect();

                // PERBAIKAN DI SINI: 
                // Langsung gunakan parameter $id dari URL, tidak perlu getPost lagi!
                $id_program = $id;

                $program = $db->table('donasi_post')->select('judul')->where('id', $id_program)->get()->getRowArray();
                $programName = $program['judul'] ?? 'Program Umum';

                // Ambil nominal asli dari input hidden
                $jumlahReal = $this->request->getPost('jumlah');

                $templateRaw = $settings['wa_msg_received'] ?? "Ada donasi baru masuk dari {{nama}} sebesar {{nominal}} untuk program {{program}}.";
                $templateBersih = $this->htmlToWhatsApp($templateRaw);

                $pesanFinal = strtr($templateBersih, [
                    '{{site_name}}'    => $settings['site_name'] ?? 'Open Donasi',
                    '{{nama}}'         => $this->request->getPost('nama_donatur'),
                    '{{program}}'      => $programName, // Sekarang ini PASTI berisi judul asli!
                    '{{nominal}}'      => 'Rp ' . number_format($jumlahReal, 0, ',', '.'),
                    '{{jumlah}}'       => 'Rp ' . number_format($jumlahReal, 0, ',', '.'),
                    '{{type}}'         => 'Transfer',
                    '{{total}}'        => 'Rp ' . number_format($jumlahReal, 0, ',', '.'),
                    '{{nilai_barang}}' => 'Rp 0'
                ]);

                // Kirim pesan ke nomor admin
                $this->sendWhatsAppNotification($adminWa, $pesanFinal, $settings);
            }
            // ========================================================

            // return redirect()->to(...)->with('success', 'Donasi berhasil dikirim!');

            return redirect()->to(base_url('donasi/' . $id))->with('success', 'Terima kasih! Donasi Anda berhasil dikirim dan sedang menunggu konfirmasi admin.');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah bukti transfer.');
    }
}
