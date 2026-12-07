<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyPlan extends Model
{
    protected $fillable = ['user_id', 'week_number', 'label', 'planned_budget', 'note'];

    public function user() { return $this->belongsTo(User::class); }
}