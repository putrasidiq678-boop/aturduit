<?php

namespace App\Services;

use App\Enums\BudgetPeriod;
use App\Enums\TransactionType;
use App\Models\User;

class BudgetService
{
    public function getBudgetsWithUsage(User $user): array
    {
        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd   = now()->endOfMonth()->toDateString();
        $weekStart  = now()->startOfWeek()->toDateString();
        $weekEnd    = now()->endOfWeek()->toDateString();

        return $user->budgets()->with('category')->get()->map(function ($budget) use ($user, $monthStart, $monthEnd, $weekStart, $weekEnd) {
            $isWeekly = $budget->period === BudgetPeriod::Weekly;
            $start = $isWeekly ? $weekStart : $monthStart;
            $end   = $isWeekly ? $weekEnd : $monthEnd;

            $spent = (int) $user->transactions()
                ->where('type', TransactionType::Expense->value)
                ->where('category_id', $budget->category_id)
                ->whereBetween('transaction_date', [$start, $end])
                ->sum('amount');

            $limit = (int) $budget->limit_amount;
            $remaining = $limit - $spent;
            $percentage = $limit > 0 ? (int) round(($spent / $limit) * 100) : 0;

            $status = match (true) {
                $percentage > 100 => 'Terlampaui',
                $percentage >= 80 => 'Hampir Habis',
                default           => 'Aman',
            };

            return [
                'id'         => $budget->id,
                'category'   => $budget->category?->name ?? '-',
                'period'     => $isWeekly ? 'Mingguan' : 'Bulanan',
                'limit'      => $limit,
                'spent'      => $spent,
                'remaining'  => $remaining,
                'percentage' => $percentage,
                'status'     => $status,
            ];
        })->toArray();
    }
}