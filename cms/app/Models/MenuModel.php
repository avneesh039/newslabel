<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table = 'menus';
    protected $primaryKey = 'id';
    protected $allowedFields = ['label', 'category_slug', 'url', 'location', 'sort_order', 'is_active'];

    public function getActiveByLocation(string $location): array
    {
        return $this->where('location', $location)
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}
