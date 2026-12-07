<?php

namespace App\Livewire\SafeToSpend;

use App\Enums\TransactionType;
use App\Models\{User, WeeklyPlan};
use App\Services\SafeToSpendService;
use Livewire\Attributes\{Layout, Title};
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Safe-to-Spend & Rencana Mingguan — AturDuit')]
class SafeToSpendPlanner extends Component
{
    public string $next_income_date = '';
    public int $mandatory_reserve = 0;
    public array $weeklyBudgets = [];

    public function mount(): void
    {
        $user = auth()->user() ?? User::firstOrFail();
        $this->next_income_date = $user->next_income_date?->toDateString() ?? now()->addDays(14)->toDateString();
        $this->mandatory_reserve = (int) $user->mandatory_reserve;

        foreach ($user->weeklyPlans()->orderBy('week_number')->get() as $wp) {
            $this->weeklyBudgets[$wp->id] = $wp->planned_budget;
        }
    }

    public function updateParameters(): void
    {
        $this->validate([
            'next_income_date'  => 'required|date',
            'mandatory_reserve' => 'required|integer|min:0',
        ]);

        $user = auth()->user() ?? User::firstOrFail();
        $user->update([
            'next_income_date'  => $this->next_income_date,
            'mandatory_reserve' => $this->mandatory_reserve,
        ]);

        $this->dispatch('toast', message: 'Parameter Safe-to-Spend diperbarui!');
    }

    public function saveWeek(int $planId): void
    {
        $user = auth()->user() ?? User::firstOrFail();
        $amount = max(0, (int) ($this->weeklyBudgets[$planId] ?? 0));
        WeeklyPlan::where('user_id', $user->id)->where('id', $planId)->update(['planned_budget' => $amount]);
        $this->dispatch('toast', message: 'Anggaran mingguan diperbarui!');
    }

    public function render(SafeToSpendService $safeToSpend)
    {
        $user = auth()->user() ?? User::firstOrFail();
        $sts = $safeToSpend->calculate($user);

        $monthExpenses = $user->transactions()
            ->where('type', TransactionType::Expense->value)
            ->whereBetween('transaction_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->get();

        $actuals = [1 => 0, 2 => 0, 3 => 0, 4 => 0];
        foreach ($monthExpenses as $tx) {
            $day = (int) $tx->transaction_date->format('j');
            $w = $day <= 7 ? 1 : ($day <= 14 ? 2 : ($day <= 21 ? 3 : 4));
            $actuals[$w] += $tx->amount;
        }

        return view('livewire.safe-to-spend.safe-to-spend-planner', [
            'sts'         => $sts,
            'weeklyPlans' => $user->weeklyPlans()->orderBy('week_number')->get(),
            'actuals'     => $actuals,
        ]);
    }
}