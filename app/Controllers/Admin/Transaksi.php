<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DonasiPostModel;

class Transaksi extends BaseController
{
    protected $donasiModel;
    protected $db;

    public function __construct()
    {
        $this->donasiModel = new DonasiPostModel();
        $this->db          = \Config\Database::connect();
    }

    // Menampilkan halaman form tambah transaksi manual
    public function add()
    {
        $data = [
            'page_title' => 'Tambah Transaksi Manual',
            // Ambil semua daftar program donasi untuk dropdown pilihan
            'program'    => $this->donasiModel->orderBy('judul', 'ASC')->findAll()
        ];

        return view('admin/transaksi/add', $data);
    }

    // Memproses penyimpanan data transaksi
    public function store()
    {
        // Bersihkan input nominal dari titik ribuan
        $jumlahReal = floatval(str_replace('.', '', $this->request->getPost('jumlah')));

        $dataInsert = [
            'id_donasi'         => $this->request->getPost('id_donasi'),
            'nama_donatur'      => trim($this->request->getPost('nama_donatur')),
            'jumlah'            => $jumlahReal,
            'metode'            => $this->request->getPost('metode') ?? 'cash',
            'tanggal_transaksi' => $this->request->getPost('tanggal_transaksi')
        ];

        // Langsung masukkan ke tabel transaksi (tanpa perlu pending/verifikasi)
        $insert = $this->db->table('donasi_transaksi')->insert($dataInsert);

        if ($insert) {
            // Setelah sukses, arahkan admin ke halaman laporan
            return redirect()->to(base_url('admin/laporan'))->with('success', 'Transaksi manual berhasil ditambahkan dan masuk ke laporan!');
        } else {
            return redirect()->back()->with('error', 'Gagal menyimpan data transaksi.');
        }
    }
}
