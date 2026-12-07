<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavingsContribution extends Model
{
    protected $fillable = ['savings_goal_id', 'user_id', 'amount', 'contribution_date', 'note'];

    protected function casts(): array
    {
        return ['contribution_date' => 'date'];
    }

    public function savingsGoal() { return $this->belongsTo(SavingsGoal::class); }
    public function user() { return $this->belongsTo(User::class); }
}