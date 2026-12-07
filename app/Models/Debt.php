<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    protected $fillable = [
        'user_id', 'name', 'category', 'total_amount',
        'paid_amount', 'installments', 'payment_amount', 'due_date', 'note',
    ];

    protected function casts(): array
    {
        return ['due_date' => 'date'];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function payments() { return $this->hasMany(DebtPayment::class); }

    public function remainingAmount(): int
    {
        return max(0, (int) $this->total_amount - (int) $this->paid_amount);
    }
}