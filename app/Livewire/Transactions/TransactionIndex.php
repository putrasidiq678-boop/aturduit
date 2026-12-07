<?php

namespace App\Livewire\Transactions;

use App\Models\{Category, Transaction, User};
use Livewire\Attributes\{Layout, On, Title};
use Livewire\{Component, WithPagination};

#[Layout('layouts.app')]
#[Title('Transaksi — AturDuit')]
class TransactionIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $type = 'all';
    public string $categoryId = 'all';
    public string $period = 'month';

    public function updated($prop): void
    {
        if (in_array($prop, ['search', 'type', 'categoryId', 'period'])) {
            $this->resetPage();
        }
    }

    #[On('transaction-saved')]
    public function refreshList(): void {}

    public function delete(int $id): void
    {
        $user = auth()->user() ?? User::firstOrFail();
        Transaction::where('user_id', $user->id)->where('id', $id)->delete();
        $this->dispatch('toast', message: 'Transaksi berhasil dihapus.');
    }

    public function render()
    {
        $user = auth()->user() ?? User::firstOrFail();
        $today = now()->toDateString();

        $dailyExp = (int) $user->transactions()->where('type', 'expense')->whereDate('transaction_date', $today)->sum('amount');
        $weeklyExp = (int) $user->transactions()->where('type', 'expense')->whereBetween('transaction_date', [now()->subDays(6)->toDateString(), $today])->sum('amount');
        $monthlyExp = (int) $user->transactions()->where('type', 'expense')->whereBetween('transaction_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])->sum('amount');

        $query = $user->transactions()->with('category')
            ->when($this->type !== 'all', fn ($q) => $q->where('type', $this->type))
            ->when($this->categoryId !== 'all', fn ($q) => $q->where('category_id', $this->categoryId))
            ->when($this->search !== '', fn ($q) => $q->where(fn ($sub) => $sub->where('name', 'like', "%{$this->search}%")->orWhere('note', 'like', "%{$this->search}%")))
            ->when($this->period === 'today', fn ($q) => $q->whereDate('transaction_date', $today))
            ->when($this->period === 'week', fn ($q) => $q->whereBetween('transaction_date', [now()->subDays(6)->toDateString(), $today]))
            ->when($this->period === 'month', fn ($q) => $q->whereBetween('transaction_date', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()]))
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');

        return view('livewire.transactions.transaction-index', [
            'transactions' => $query->paginate(12),
            'categories'   => Category::orderBy('type')->orderBy('name')->get(),
            'dailyExp'     => $dailyExp,
            'weeklyExp'    => $weeklyExp,
            'monthlyExp'   => $monthlyExp,
        ]);
    }
}