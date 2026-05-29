<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SettingModel;
use Dompdf\Dompdf;

class Laporan extends BaseController
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $start = $this->request->getGet('start') ?? '';
        $end   = $this->request->getGet('end') ?? '';

        // 1. Kondisi Filter Query
        $whereTrans = "";
        $wherePending = "";
        if ($start && $end) {
            $whereTrans   = " AND (t.tanggal_transaksi BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59')";
            $wherePending = " AND (p.tanggal_pengajuan BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59')";
        }

        // 2. Query Ringkasan Program Donasi
        $queryProgram = $this->db->query("
            SELECT d.id, d.judul, d.status_donasi, d.tanggal_ditutup,
                   COUNT(DISTINCT t.id) AS jumlah_donatur,
                   COALESCE(SUM(t.jumlah), 0) AS total_donasi
            FROM donasi_post d
            LEFT JOIN donasi_transaksi t ON d.id = t.id_donasi {$whereTrans}
            GROUP BY d.id, d.judul, d.status_donasi, d.tanggal_ditutup
            ORDER BY d.id DESC
        ");

        // 3. Query Detail Transaksi Donatur
        $queryDonatur = $this->db->query("
            SELECT t.id, t.nama_donatur, t.jumlah, t.metode, t.tanggal_transaksi, p.judul AS nama_program
            FROM donasi_transaksi t
            LEFT JOIN donasi_post p ON t.id_donasi = p.id
            WHERE 1=1 {$whereTrans}
            ORDER BY t.tanggal_transaksi DESC
        ");

        // 4. Hitung Nilai Barang untuk Tiap Transaksi (jika ada donasi material)
        $donaturList = $queryDonatur->getResultArray();
        foreach ($donaturList as &$d) {
            $bq = $this->db->query("
                SELECT SUM(di.qty * i.harga_per_unit) as nilai_barang
                FROM donation_items di
                JOIN donasi_items i ON di.item_id = i.id
                WHERE di.donation_id = ?
            ", [$d['id']])->getRowArray();

            $d['nilai_barang'] = floatval($bq['nilai_barang'] ?? 0);
            $d['total_semua']  = floatval($d['jumlah']) + $d['nilai_barang'];
        }

        // 5. Data untuk Chart/Grafik Batang (5 Program Terbaru)
        $queryChart = $this->db->query("
            SELECT d.judul, COALESCE(SUM(t.jumlah), 0) AS total
            FROM donasi_post d
            LEFT JOIN donasi_transaksi t ON d.id = t.id_donasi
            GROUP BY d.id, d.judul ORDER BY d.id DESC LIMIT 5
        ")->getResultArray();

        $data = [
            'page_title'   => 'Laporan & Statistik Donasi',
            'start'        => $start,
            'end'          => $end,
            'programs'     => $queryProgram->getResultArray(),
            'donaturs'     => $donaturList,
            'chart_labels' => array_column(array_reverse($queryChart), 'judul'),
            'chart_data'   => array_column(array_reverse($queryChart), 'total'),
        ];

        return view('admin/laporan/index', $data);
    }

    // --- FITUR EKSPOR EXCEL RINGKASAN PROGRAM ---
    public function excelProgram()
    {
        $start = $this->request->getGet('start');
        $end   = $this->request->getGet('end');
        $where = ($start && $end) ? " WHERE t.tanggal_transaksi BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'" : "";

        $query = $this->db->query("
            SELECT d.judul, d.status_donasi, d.tanggal_ditutup, COUNT(DISTINCT t.id) AS jumlah_donatur, COALESCE(SUM(t.jumlah),0) AS total_donasi
            FROM donasi_post d LEFT JOIN donasi_transaksi t ON d.id = t.id_donasi {$where}
            GROUP BY d.id, d.judul, d.status_donasi, d.tanggal_ditutup
        ")->getResultArray();

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=Laporan_Ringkasan_Program_" . date('Ymd') . ".xls");

        echo view('admin/laporan/export_excel_program', ['data' => $query]);
        exit;
    }

    // --- FITUR EKSPOR EXCEL DETAIL DONATUR ---
    public function excelDonatur()
    {
        $start = $this->request->getGet('start');
        $end   = $this->request->getGet('end');
        $where = ($start && $end) ? " WHERE t.tanggal_transaksi BETWEEN '{$start} 00:00:00' AND '{$end} 23:59:59'" : "";

        $query = $this->db->query("
            SELECT t.id, t.nama_donatur, t.jumlah, t.metode, t.tanggal_transaksi, p.judul AS program
            FROM donasi_transaksi t LEFT JOIN donasi_post p ON p.id = t.id_donasi {$where}
            ORDER BY t.tanggal_transaksi ASC
        ")->getResultArray();

        foreach ($query as &$row) {
            $bq = $this->db->query("SELECT SUM(di.qty * i.harga_per_unit) as nb FROM donation_items di JOIN donasi_items i ON di.item_id = i.id WHERE di.donation_id = {$row['id']}")->getRowArray();
            $row['nilai_barang'] = floatval($bq['nb'] ?? 0);
        }

        header("Content-Type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=Laporan_Detail_Donatur_" . date('Ymd') . ".xls");

        echo view('admin/laporan/export_excel_donatur', ['data' => $query]);
        exit;
    }
}
