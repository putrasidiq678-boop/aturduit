<?php

namespace App\Livewire\Savings;

use App\Enums\TransactionType;
use App\Models\{Category, SavingsContribution, SavingsGoal, Transaction, User};
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\{Layout, Title};
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Tujuan Tabungan — AturDuit')]
class SavingsGoalManager extends Component
{
    public string $name = '';
    public int|string $target_amount = '';
    public int|string $current_amount = 0;
    public int|string $routine_contribution = 200000;
    public array $depositAmounts = [];

    public function createGoal(): void
    {
        $this->validate([
            'name'                 => 'required|string|max:120',
            'target_amount'        => 'required|integer|min:1000',
            'current_amount'       => 'required|integer|min:0',
            'routine_contribution' => 'required|integer|min:0',
        ]);

        $user = auth()->user() ?? User::firstOrFail();

        SavingsGoal::create([
            'user_id'              => $user->id,
            'name'                 => $this->name,
            'target_amount'        => (int) $this->target_amount,
            'current_amount'       => (int) $this->current_amount,
            'routine_contribution' => (int) $this->routine_contribution,
            'is_achieved'          => (int) $this->current_amount >= (int) $this->target_amount,
        ]);

        $this->reset(['name', 'target_amount']);
        $this->current_amount = 0;
        $this->dispatch('toast', message: 'Target tabungan ditambahkan!');
    }

    public function deposit(int $goalId): void
    {
        $amount = (int) ($this->depositAmounts[$goalId] ?? 0);
        if ($amount <= 0) return;

        $user = auth()->user() ?? User::firstOrFail();
        $goal = SavingsGoal::where('user_id', $user->id)->findOrFail($goalId);

        DB::transaction(function () use ($user, $goal, $amount) {
            $newTotal = $goal->current_amount + $amount;
            $goal->update([
                'current_amount' => $newTotal,
                'is_achieved'    => $newTotal >= $goal->target_amount,
            ]);

            SavingsContribution::create([
                'savings_goal_id'   => $goal->id,
                'user_id'           => $user->id,
                'amount'            => $amount,
                'contribution_date' => now()->toDateString(),
                'note'              => 'Setoran tabungan',
            ]);

            $catId = Category::where('name', 'Tabungan')->value('id');
            Transaction::create([
                'user_id'          => $user->id,
                'category_id'      => $catId,
                'type'             => TransactionType::Expense->value,
                'name'             => "Tabungan: {$goal->name}",
                'amount'           => $amount,
                'transaction_date' => now()->toDateString(),
                'payment_method'   => 'Transfer Bank',
                'note'             => 'Setoran target tabungan',
            ]);
        });

        unset($this->depositAmounts[$goalId]);
        $this->dispatch('toast', message: 'Setoran tabungan berhasil dicatat!');
    }

    public function deleteGoal(int $goalId): void
    {
        $user = auth()->user() ?? User::firstOrFail();
        SavingsGoal::where('user_id', $user->id)->where('id', $goalId)->delete();
        $this->dispatch('toast', message: 'Target tabungan dihapus.');
    }

    public function render()
    {
        $user = auth()->user() ?? User::firstOrFail();
        return view('livewire.savings.savings-goal-manager', [
            'goals' => $user->savingsGoals()->latest()->get(),
        ]);
    }
}