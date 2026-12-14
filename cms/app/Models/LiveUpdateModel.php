<?php

namespace App\Models;

use CodeIgniter\Model;

class LiveUpdateModel extends Model
{
    protected $table = 'live_updates';
    protected $primaryKey = 'id';
    protected $allowedFields = ['time_label', 'content', 'sort_order', 'is_active'];

    public function getActive(): array
    {
        return $this->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }
}
