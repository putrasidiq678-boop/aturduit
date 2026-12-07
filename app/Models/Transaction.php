<?php

namespace App\Models;

use App\Enums\TransactionType;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'type', 'name', 'amount',
        'transaction_date', 'payment_method', 'is_recurring',
        'recurring_frequency', 'note',
    ];

    protected function casts(): array
    {
        return [
            'type' => TransactionType::class,
            'transaction_date' => 'date',
            'is_recurring' => 'boolean',
        ];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function category() { return $this->belongsTo(Category::class); }
}