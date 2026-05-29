<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DonasiItemModel;

class Items extends BaseController
{
    protected $itemModel;

    public function __construct()
    {
        $this->itemModel = new DonasiItemModel();
    }

    public function index()
    {
        $data = [
            'page_title' => 'Kelola Harga Barang',
            // Mengambil semua item dan diurutkan berdasarkan abjad
            'items'      => $this->itemModel->orderBy('name', 'ASC')->findAll()
        ];

        return view('admin/items/index', $data);
    }

    // Fungsi pengganti update_harga.php
    public function updateHarga()
    {
        // Menangkap data JSON dari Javascript (Fetch API)
        $json = $this->request->getJSON();

        if (!$json) {
            return $this->response->setJSON(['success' => false, 'message' => 'Data tidak valid.']);
        }

        $id = intval($json->id);
        $harga_input = $json->harga ?? '0';

        // Membersihkan titik ribuan agar aman masuk ke database
        $harga_bersih = str_replace('.', '', $harga_input);
        $harga_final  = floatval($harga_bersih);

        if ($id < 1) {
            return $this->response->setJSON(['success' => false, 'message' => 'ID barang tidak ditemukan.']);
        }

        // Eksekusi update ke database menggunakan Model
        $update = $this->itemModel->update($id, ['harga_per_unit' => $harga_final]);

        if ($update) {
            return $this->response->setJSON(['success' => true, 'message' => 'Harga berhasil diperbarui!']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Gagal memperbarui harga.']);
        }
    }
}
