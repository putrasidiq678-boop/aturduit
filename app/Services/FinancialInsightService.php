<?php

namespace App\Services;

use App\Enums\TransactionType;
use App\Models\User;

class FinancialInsightService
{
    public function __construct(
        private readonly FinancialSummaryService $summaryService,
        private readonly BudgetService $budgetService
    ) {}

    public function generate(User $user): array
    {
        $insights = [];
        $nowTotals = $this->summaryService->getPeriodTotals($user, now()->startOfMonth(), now()->endOfMonth());

        $foodNow = (int) $user->transactions()
            ->where('type', TransactionType::Expense->value)
            ->whereBetween('transaction_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->whereHas('category', fn ($q) => $q->where('name', 'Makanan'))
            ->sum('amount');

        $foodPrev = (int) $user->transactions()
            ->where('type', TransactionType::Expense->value)
            ->whereBetween('transaction_date', [now()->subMonth()->startOfMonth()->toDateString(), now()->subMonth()->endOfMonth()->toDateString()])
            ->whereHas('category', fn ($q) => $q->where('name', 'Makanan'))
            ->sum('amount');

        if ($foodPrev > 0 && $foodNow > $foodPrev) {
            $pct = (int) round((($foodNow - $foodPrev) / $foodPrev) * 100);
            $insights[] = ['type' => 'warn', 'text' => "Pengeluaran Makanan bulan ini naik {$pct}% dibanding bulan sebelumnya."];
        }

        foreach ($this->budgetService->getBudgetsWithUsage($user) as $b) {
            if ($b['percentage'] > 100) {
                $insights[] = ['type' => 'danger', 'text' => "Anggaran {$b['category']} terlampaui ({$b['percentage']}%)."];
            } elseif ($b['percentage'] >= 80) {
                $insights[] = ['type' => 'warn', 'text' => "Anggaran {$b['category']} hampir habis ({$b['percentage']}%)."];
            }
        }

        if ($nowTotals['total_income'] > 0 && $nowTotals['net_cash_flow'] >= 0) {
            $insights[] = ['type' => 'good', 'text' => 'Cash flow bulan ini positif Rp' . number_format($nowTotals['net_cash_flow'], 0, ',', '.') . '.'];
        } elseif ($nowTotals['total_expense'] > $nowTotals['total_income']) {
            $insights[] = ['type' => 'danger', 'text' => 'Pengeluaran bulan ini melebihi pemasukan sebesar Rp' . number_format(abs($nowTotals['net_cash_flow']), 0, ',', '.') . '.'];
        }

        return array_slice($insights, 0, 4);
    }
}