<?php

namespace App\Models;

use CodeIgniter\Model;

class LoginLogModel extends Model
{
    protected $table         = 'login_logs';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['email_attempt', 'ip_address', 'user_agent', 'status'];
    protected $useTimestamps = false; // Kita pakai CURRENT_TIMESTAMP dari MySQL
}
