<?php

namespace App\Livewire\Debts;

use App\Enums\{DebtCategory, TransactionType};
use App\Models\{Category, Debt, DebtPayment, Transaction, User};
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\{Layout, Title};
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Utang & Tagihan — AturDuit')]
class DebtTracker extends Component
{
    public string $name = '';
    public string $category = 'Tagihan Listrik';
    public int|string $total_amount = '';
    public string $due_date = '';
    public array $payAmounts = [];

    public function mount(): void
    {
        $this->due_date = now()->addDays(7)->toDateString();
    }

    public function createDebt(): void
    {
        $this->validate([
            'name'         => 'required|string|max:120',
            'category'     => 'required|string',
            'total_amount' => 'required|integer|min:1000',
            'due_date'     => 'required|date',
        ]);

        $user = auth()->user() ?? User::firstOrFail();

        Debt::create([
            'user_id'      => $user->id,
            'name'         => $this->name,
            'category'     => $this->category,
            'total_amount' => (int) $this->total_amount,
            'paid_amount'  => 0,
            'due_date'     => $this->due_date,
        ]);

        $this->reset(['name', 'total_amount']);
        $this->dispatch('toast', message: 'Kewajiban/tagihan ditambahkan!');
    }

    public function pay(int $debtId): void
    {
        $user = auth()->user() ?? User::firstOrFail();
        $debt = Debt::where('user_id', $user->id)->findOrFail($debtId);
        $rem = $debt->remainingAmount();
        $amount = min($rem, (int) ($this->payAmounts[$debtId] ?? $rem));

        if ($amount <= 0) return;

        DB::transaction(function () use ($user, $debt, $amount) {
            $debt->increment('paid_amount', $amount);

            DebtPayment::create([
                'debt_id'      => $debt->id,
                'user_id'      => $user->id,
                'amount'       => $amount,
                'payment_date' => now()->toDateString(),
                'note'         => 'Pembayaran tagihan',
            ]);

            $catId = Category::where('name', 'Pembayaran Utang')->value('id');
            Transaction::create([
                'user_id'          => $user->id,
                'category_id'      => $catId,
                'type'             => TransactionType::Expense->value,
                'name'             => "Bayar: {$debt->name}",
                'amount'           => $amount,
                'transaction_date' => now()->toDateString(),
                'payment_method'   => 'Transfer Bank',
                'note'             => "Pelunasan {$debt->category}",
            ]);
        });

        unset($this->payAmounts[$debtId]);
        $this->dispatch('toast', message: 'Pembayaran tercatat! Saldo & Safe-to-Spend otomatis disesuaikan.');
    }

    public function deleteDebt(int $debtId): void
    {
        $user = auth()->user() ?? User::firstOrFail();
        Debt::where('user_id', $user->id)->where('id', $debtId)->delete();
        $this->dispatch('toast', message: 'Tagihan dihapus.');
    }

    public function render()
    {
        $user = auth()->user() ?? User::firstOrFail();
        $debts = $user->debts()->orderBy('due_date')->get();

        return view('livewire.debts.debt-tracker', [
            'debts'       => $debts,
            'totalRemain' => $debts->sum(fn ($d) => $d->remainingAmount()),
            'categories'  => DebtCategory::cases(),
        ]);
    }
}