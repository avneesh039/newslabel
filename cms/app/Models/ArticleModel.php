<?php

namespace App\Models;

use CodeIgniter\Model;

class ArticleModel extends Model
{
    protected $table = 'articles';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'category_id', 'title', 'slug', 'summary', 'body', 'author',
        'location_name', 'gradient_css', 'image_path', 'is_lead',
        'is_breaking', 'is_published', 'likes',
    ];

    public function getPublishedWithCategory(): array
    {
        return $this->select('articles.*, categories.name AS category_name, categories.slug AS category_slug, categories.badge_color')
            ->join('categories', 'categories.id = articles.category_id', 'left')
            ->where('articles.is_published', 1)
            ->orderBy('articles.is_lead', 'DESC')
            ->orderBy('articles.id', 'DESC')
            ->findAll();
    }

    public function getAllWithCategory(): array
    {
        return $this->select('articles.*, categories.name AS category_name')
            ->join('categories', 'categories.id = articles.category_id', 'left')
            ->orderBy('articles.id', 'DESC')
            ->findAll();
    }
}
