<?php

namespace App\Livewire\Budgets;

use App\Models\{Budget, Category, User};
use App\Services\BudgetService;
use Livewire\Attributes\{Layout, Title};
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Smart Budgeting — AturDuit')]
class BudgetManager extends Component
{
    public ?int $category_id = null;
    public int|string $limit_amount = '';
    public string $period = 'monthly';

    public function save(): void
    {
        $this->validate([
            'category_id'  => 'required|exists:categories,id',
            'limit_amount' => 'required|integer|min:1000',
            'period'       => 'required|in:weekly,monthly',
        ]);

        $user = auth()->user() ?? User::firstOrFail();

        Budget::updateOrCreate(
            ['user_id' => $user->id, 'category_id' => $this->category_id, 'period' => $this->period],
            ['limit_amount' => (int) $this->limit_amount]
        );

        $this->reset(['limit_amount']);
        $this->dispatch('toast', message: 'Anggaran berhasil disimpan!');
    }

    public function delete(int $id): void
    {
        $user = auth()->user() ?? User::firstOrFail();
        Budget::where('user_id', $user->id)->where('id', $id)->delete();
        $this->dispatch('toast', message: 'Anggaran dihapus.');
    }

    public function render(BudgetService $budgetService)
    {
        $user = auth()->user() ?? User::firstOrFail();
        $budgets = $budgetService->getBudgetsWithUsage($user);

        return view('livewire.budgets.budget-manager', [
            'budgets'           => $budgets,
            'expenseCategories' => Category::where('type', 'expense')->orderBy('group_name')->orderBy('name')->get(),
            'totalLimit'        => collect($budgets)->sum('limit'),
            'totalSpent'        => collect($budgets)->sum('spent'),
            'totalRemaining'    => collect($budgets)->sum('remaining'),
        ]);
    }
}