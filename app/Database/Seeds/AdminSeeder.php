<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Mengubah password teks biasa menjadi hash yang aman
        $data = [
            [
                'id'       => 1,
                'email'    => 'sasakoswara123@gmail.com',
                'password' => password_hash('Admin2025', PASSWORD_DEFAULT),
            ],
            [
                'id'       => 2,
                'email'    => 'riza@mail.com',
                'password' => password_hash('tes123', PASSWORD_DEFAULT),
            ]
        ];

        $this->db->table('admin')->upsertBatch($data);
    }
}
