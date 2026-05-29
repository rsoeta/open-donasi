<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table            = 'settings';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['skey', 'svalue'];

    /**
     * Mengambil semua pengaturan dan menyusunnya menjadi key-value array
     */
    public function getAsArray(): array
    {
        $settings = $this->findAll();
        $output = [];

        foreach ($settings as $setting) {
            $output[$setting['skey']] = $setting['svalue'];
        }

        return $output;
    }

    /**
     * Menyimpan atau memperbarui pengaturan berdasarkan skey
     */
    public function setKeyValue(string $key, string $value): void
    {
        $exist = $this->where('skey', $key)->first();
        if ($exist) {
            $this->update($exist['id'], ['svalue' => $value]);
        } else {
            $this->insert(['skey' => $key, 'svalue' => $value]);
        }
    }
}
