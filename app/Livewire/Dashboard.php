<?php

namespace App\Livewire;

use App\Enums\TransactionType;
use App\Models\User;
use App\Services\{BudgetService, FinancialInsightService, FinancialSummaryService, SafeToSpendService};
use Livewire\Attributes\{Layout, On, Title};
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Dashboard Keuangan — AturDuit')]
class Dashboard extends Component
{
    #[On('transaction-saved')]
    public function refreshDashboard(): void
    {
        // Otomatis render ulang saat transaksi baru ditambahkan atau diubah
    }

    public function render(
        FinancialSummaryService $summary,
        SafeToSpendService $safeToSpend,
        BudgetService $budgetService,
        FinancialInsightService $insightService
    ) {
        $user = auth()->user() ?? User::firstOrFail();

        $availableBalance = $summary->getAvailableBalance($user);
        $monthTotals = $summary->getPeriodTotals($user, now()->startOfMonth(), now()->endOfMonth());
        $sts = $safeToSpend->calculate($user);
        $budgets = $budgetService->getBudgetsWithUsage($user);
        $insights = $insightService->generate($user);

        // Data Grafik Pengeluaran per Kategori (Bulan Ini)
        $catExpenses = $user->transactions()
            ->with('category')
            ->where('type', TransactionType::Expense->value)
            ->whereBetween('transaction_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->get()
            ->groupBy(fn ($tx) => $tx->category?->name ?? 'Lainnya')
            ->map(fn ($items) => (int) $items->sum('amount'));

        // Data Grafik Pemasukan vs Pengeluaran 6 Bulan Terakhir
        $months = [];
        $incSeries = [];
        $expSeries = [];
        for ($i = 5; $i >= 0; $i--) {
            $d = now()->subMonths($i);
            $months[] = $d->translatedFormat('M');
            $t = $summary->getPeriodTotals($user, $d->copy()->startOfMonth(), $d->copy()->endOfMonth());
            $incSeries[] = $t['total_income'];
            $expSeries[] = $t['total_expense'];
        }

        return view('livewire.dashboard', [
            'user'             => $user,
            'availableBalance' => $availableBalance,
            'monthTotals'      => $monthTotals,
            'sts'              => $sts,
            'totalSavings'     => $summary->getTotalSavings($user),
            'totalDebt'        => $summary->getTotalDebtRemaining($user),
            'totalBudgetRem'   => collect($budgets)->sum('remaining'),
            'insights'         => $insights,
            'catExpenses'      => $catExpenses,
            'months'           => $months,
            'incSeries'        => $incSeries,
            'expSeries'        => $expSeries,
        ]);
    }
}