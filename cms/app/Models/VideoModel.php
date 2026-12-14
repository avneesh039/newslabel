<?php

namespace App\Models;

use CodeIgniter\Model;

class VideoModel extends Model
{
    protected $table = 'videos';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'title', 'duration', 'source_type', 'youtube_id',
        'video_url', 'thumbnail_url', 'poster_gradient',
        'sort_order', 'is_active',
    ];

    public function getActive(): array
    {
        return $this->where('is_active', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'DESC')
            ->findAll();
    }
}
