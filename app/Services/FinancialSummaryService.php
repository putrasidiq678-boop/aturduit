<?php

namespace App\Services;

use App\Enums\TransactionType;
use App\Models\User;
use Carbon\Carbon;

class FinancialSummaryService
{
    public function getAvailableBalance(User $user): int
    {
        $income = (int) $user->transactions()
            ->where('type', TransactionType::Income->value)
            ->sum('amount');

        $expense = (int) $user->transactions()
            ->where('type', TransactionType::Expense->value)
            ->sum('amount');

        // Transfer antar-akun sengaja tidak dihitung agar saldo total tetap akurat
        return (int) $user->initial_balance + $income - $expense;
    }

    public function getPeriodTotals(User $user, Carbon $start, Carbon $end): array
    {
        $base = $user->transactions()
            ->whereBetween('transaction_date', [$start->toDateString(), $end->toDateString()]);

        $income = (int) (clone $base)->where('type', TransactionType::Income->value)->sum('amount');
        $expense = (int) (clone $base)->where('type', TransactionType::Expense->value)->sum('amount');

        return [
            'total_income'  => $income,
            'total_expense' => $expense,
            'net_cash_flow' => $income - $expense,
        ];
    }

    public function getTotalSavings(User $user): int
    {
        return (int) $user->savingsGoals()->sum('current_amount');
    }

    public function getTotalDebtRemaining(User $user): int
    {
        return (int) $user->debts->sum(fn ($debt) => $debt->remainingAmount());
    }
}