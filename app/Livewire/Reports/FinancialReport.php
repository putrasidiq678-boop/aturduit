<?php

namespace App\Livewire\Reports;

use App\Enums\TransactionType;
use App\Models\User;
use App\Services\{BudgetService, FinancialSummaryService, SafeToSpendService};
use Livewire\Attributes\{Layout, Title};
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Layout('layouts.app')]
#[Title('Laporan Keuangan — AturDuit')]
class FinancialReport extends Component
{
    public string $period = 'bulanan';

    private function getRange(): array
    {
        return match ($this->period) {
            'harian'   => [now()->startOfDay(), now()->endOfDay()],
            'mingguan' => [now()->subDays(6)->startOfDay(), now()->endOfDay()],
            'tahunan'  => [now()->startOfYear(), now()->endOfYear()],
            default    => [now()->startOfMonth(), now()->endOfMonth()],
        };
    }

    public function exportCsv(): StreamedResponse
    {
        $user = auth()->user() ?? User::firstOrFail();
        [$start, $end] = $this->getRange();

        $rows = $user->transactions()->with('category')
            ->whereBetween('transaction_date', [$start->toDateString(), $end->toDateString()])
            ->orderByDesc('transaction_date')->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Tanggal', 'Jenis', 'Nama', 'Kategori', 'Metode', 'Nominal', 'Catatan']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->transaction_date->toDateString(), $r->type->value, $r->name,
                    $r->category?->name ?? 'Transfer', $r->payment_method, $r->amount, $r->note,
                ]);
            }
            fclose($out);
        }, "laporan-aturduit-{$this->period}.csv");
    }

    public function render(FinancialSummaryService $summary, SafeToSpendService $stsService, BudgetService $budgetService)
    {
        $user = auth()->user() ?? User::firstOrFail();
        [$start, $end] = $this->getRange();

        $totals = $summary->getPeriodTotals($user, $start, $end);
        $balance = $summary->getAvailableBalance($user);
        $sts = $stsService->calculate($user);
        $budgets = $budgetService->getBudgetsWithUsage($user);
        $totalDebt = $summary->getTotalDebtRemaining($user);
        $totalSavings = $summary->getTotalSavings($user);

        // Cashflow Forecast 7 & 30 hari
        $monthExp = $summary->getPeriodTotals($user, now()->startOfMonth(), now()->endOfMonth())['total_expense'];
        $avgDailyExp = $monthExp > 0 ? (int) round($monthExp / max(1, now()->day)) : 35000;
        $recurringInc = (int) $user->transactions()->where('type', TransactionType::Income->value)->where('is_recurring', true)->sum('amount');

        $forecast7  = $balance - ($avgDailyExp * 7) - $sts['unpaid_bills'];
        $forecast30 = $balance + $recurringInc - ($avgDailyExp * 30) - $totalDebt;

        $txCount = $user->transactions()->count();
        $health = [
            ['label' => 'Konsistensi Pencatatan', 'status' => $txCount >= 5 ? 'Baik' : ($txCount > 0 ? 'Perlu Perhatian' : 'Belum Cukup Data')],
            ['label' => 'Arus Kas Bulan Ini', 'status' => $txCount < 3 ? 'Belum Cukup Data' : ($totals['net_cash_flow'] >= 0 ? 'Baik' : 'Perlu Perhatian')],
            ['label' => 'Kondisi Anggaran', 'status' => empty($budgets) ? 'Belum Cukup Data' : (collect($budgets)->contains(fn ($b) => $b['percentage'] > 100) ? 'Perlu Perhatian' : 'Baik')],
            ['label' => 'Kesiapan Dana Safe-to-Spend', 'status' => $sts['flexible_funds'] > 0 ? 'Baik' : 'Perlu Perhatian'],
        ];

        return view('livewire.reports.financial-report', compact(
            'totals', 'totalSavings', 'totalDebt', 'forecast7', 'forecast30', 'avgDailyExp', 'health', 'start', 'end'
        ));
    }
}