<?php

namespace App\Models;

use CodeIgniter\Model;

class DonasiItemModel extends Model
{
    protected $table            = 'donasi_items';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['donasi_post_id', 'name', 'unit', 'harga_per_unit', 'is_active', 'created_at'];
}
