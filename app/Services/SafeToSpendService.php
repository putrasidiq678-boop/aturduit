<?php

namespace App\Services;

use App\Enums\SafeToSpendStatus;
use App\Enums\TransactionType;
use App\Models\User;
use Carbon\Carbon;

class SafeToSpendService
{
    public function __construct(
        private readonly FinancialSummaryService $summaryService
    ) {}

    public function calculate(User $user, ?Carbon $today = null): array
    {
        $today = ($today ?? now())->copy()->startOfDay();
        $nextIncomeDate = $user->next_income_date
            ? Carbon::parse($user->next_income_date)->startOfDay()
            : $today->copy()->addDays(14);

        $daysUntilIncome = max(1, (int) $today->diffInDays($nextIncomeDate, false));
        $availableBalance = $this->summaryService->getAvailableBalance($user);

        // Hanya hitung sisa kewajiban yang belum dibayar hingga tanggal pemasukan berikutnya
        $unpaidBills = (int) $user->debts()
            ->whereDate('due_date', '<=', $nextIncomeDate->toDateString())
            ->get()
            ->sum(fn ($debt) => $debt->remainingAmount());

        // Anti double-counting: kurangi target tabungan dengan yang sudah direalisasikan bulan ini
        $plannedSavings = (int) $user->savingsGoals()->sum('routine_contribution');
        $realizedSavings = (int) $user->transactions()
            ->where('type', TransactionType::Expense->value)
            ->whereBetween('transaction_date', [$today->copy()->startOfMonth()->toDateString(), $today->copy()->endOfMonth()->toDateString()])
            ->whereHas('category', fn ($q) => $q->whereIn('name', ['Tabungan', 'Dana Darurat']))
            ->sum('amount');

        $unallocatedSavings = max(0, $plannedSavings - $realizedSavings);
        $mandatoryReserve = max(0, (int) $user->mandatory_reserve);

        $flexibleFunds = $availableBalance - $unpaidBills - $unallocatedSavings - $mandatoryReserve;
        $dailySafeToSpend = (int) round($flexibleFunds / $daysUntilIncome);

        $status = match (true) {
            $flexibleFunds <= 0        => SafeToSpendStatus::Exceeded,
            $dailySafeToSpend < 25000  => SafeToSpendStatus::Warning,
            default                    => SafeToSpendStatus::Safe,
        };

        return [
            'available_balance'   => $availableBalance,
            'unpaid_bills'        => $unpaidBills,
            'unallocated_savings' => $unallocatedSavings,
            'mandatory_reserve'   => $mandatoryReserve,
            'days_until_income'   => $daysUntilIncome,
            'next_income_date'    => $nextIncomeDate->toDateString(),
            'flexible_funds'      => $flexibleFunds,
            'daily_safe_to_spend' => $dailySafeToSpend,
            'status'              => $status,
        ];
    }
}