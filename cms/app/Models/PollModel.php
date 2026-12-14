<?php

namespace App\Models;

use CodeIgniter\Model;

class PollModel extends Model
{
    protected $table = 'polls';
    protected $primaryKey = 'id';
    protected $allowedFields = ['question', 'is_active'];

    public function getActiveWithOptions(): ?array
    {
        $poll = $this->where('is_active', 1)->orderBy('id', 'DESC')->first();
        if (! $poll) {
            return null;
        }
        $options = $this->db->table('poll_options')
            ->where('poll_id', $poll['id'])
            ->orderBy('sort_order', 'ASC')
            ->get()
            ->getResultArray();
        $poll['options'] = $options;
        return $poll;
    }
}
