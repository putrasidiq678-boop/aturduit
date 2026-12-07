<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiteracyProgress extends Model
{
    protected $fillable = ['user_id', 'read_article_ids', 'quiz_score', 'quiz_answers'];

    protected function casts(): array
    {
        return [
            'read_article_ids' => 'array',
            'quiz_answers' => 'array',
        ];
    }

    public function user() { return $this->belongsTo(User::class); }
}