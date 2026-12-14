<?php

namespace App\Models;

use CodeIgniter\Model;

class HomeSectionModel extends Model
{
    protected $table = 'home_sections';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'title', 'section_type', 'category_id',
        'layout_style', 'max_items', 'sort_order', 'is_active',
    ];

    public function getActiveOrdered(): array
    {
        return $this->select('home_sections.*, categories.name AS category_name, categories.slug AS category_slug, categories.badge_color')
            ->join('categories', 'categories.id = home_sections.category_id', 'left')
            ->where('home_sections.is_active', 1)
            ->orderBy('home_sections.sort_order', 'ASC')
            ->orderBy('home_sections.id', 'ASC')
            ->findAll();
    }

    public function getAllOrdered(): array
    {
        return $this->select('home_sections.*, categories.name AS category_name')
            ->join('categories', 'categories.id = home_sections.category_id', 'left')
            ->orderBy('home_sections.sort_order', 'ASC')
            ->orderBy('home_sections.id', 'ASC')
            ->findAll();
    }
}
