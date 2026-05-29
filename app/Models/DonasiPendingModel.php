<?php

namespace App\Models;

use CodeIgniter\Model;

class DonasiPendingModel extends Model
{
    protected $table            = 'donasi_pending';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'id_donasi',
        'nama_donatur',
        'wa',
        'alamat',
        'pengiriman',
        'jumlah',
        'metode',
        'bukti',
        'catatan',
        'status',
        'tanggal_pengajuan',
        'type'
    ];
}
