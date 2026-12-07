<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavingsGoal extends Model
{
    protected $fillable = [
        'user_id', 'name', 'target_amount', 'current_amount',
        'routine_contribution', 'target_date', 'priority', 'is_achieved',
    ];

    protected function casts(): array
    {
        return [
            'target_date' => 'date',
            'is_achieved' => 'boolean',
        ];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function contributions() { return $this->hasMany(SavingsContribution::class); }

    public function progressPercentage(): float
    {
        if ($this->target_amount <= 0) return 0;
        return min(100, round(($this->current_amount / $this->target_amount) * 100, 1));
    }
}