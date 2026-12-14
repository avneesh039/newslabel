<?php

namespace App\Models;

use CodeIgniter\Model;

class SiteSettingModel extends Model
{
    protected $table = 'site_settings';
    protected $primaryKey = 'setting_key';
    protected $useAutoIncrement = false;
    protected $allowedFields = ['setting_key', 'setting_value'];
    protected $useTimestamps = false;

    public function getAllSettings(): array
    {
        $rows = $this->findAll();
        $map = [];
        foreach ($rows as $row) {
            $map[$row['setting_key']] = $row['setting_value'];
        }
        return $map;
    }

    public function upsertSettings(array $data): void
    {
        $db = $this->db;
        foreach ($data as $key => $value) {
            $exists = $db->table($this->table)->where('setting_key', $key)->countAllResults() > 0;
            if ($exists) {
                $db->table($this->table)->where('setting_key', $key)->update(['setting_value' => (string) $value]);
            } else {
                $db->table($this->table)->insert([
                    'setting_key' => $key,
                    'setting_value' => (string) $value,
                ]);
            }
        }
    }
}
