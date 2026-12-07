<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LiteracyArticle extends Model
{
    protected $fillable = ['category', 'title', 'body', 'reference'];
}