<?php

namespace App\Models;

use CodeIgniter\Model;

class DonasiPostModel extends Model
{
    protected $table            = 'donasi_post';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'judul',
        'gambar',
        'deskripsi',
        'target_donasi',
        'terkumpul',
        'status',
        'status_donasi',
        'tanggal_ditutup',
        'tanggal_post',
        'accepts_goods',
        'goods_note'
    ];

    /**
     * Mengambil semua program donasi yang aktif beserta total kalkulasi transaksi
     */
    public function getActiveDonations(): array
    {
        return $this->select('donasi_post.id, donasi_post.judul, donasi_post.gambar, donasi_post.deskripsi, donasi_post.target_donasi, donasi_post.status_donasi')
            ->select('IFNULL(SUM(donasi_transaksi.jumlah), 0) as total_terkumpul')
            ->join('donasi_transaksi', 'donasi_post.id = donasi_transaksi.id_donasi', 'left')
            ->where('donasi_post.status_donasi', 'aktif')
            ->groupBy('donasi_post.id')
            ->orderBy('donasi_post.id', 'DESC')
            ->findAll();
    }

    /**
     * Mengambil satu detail program donasi berdasarkan ID beserta total transaksi terverifikasi
     */
    public function getDonationDetail($id)
    {
        return $this->select('donasi_post.*')
            ->select('IFNULL(SUM(donasi_transaksi.jumlah), 0) as total_terkumpul')
            ->join('donasi_transaksi', 'donasi_post.id = donasi_transaksi.id_donasi', 'left')
            ->where('donasi_post.id', $id)
            ->groupBy('donasi_post.id')
            ->first();
    }
}
