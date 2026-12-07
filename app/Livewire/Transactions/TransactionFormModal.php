<?php

namespace App\Livewire\Transactions;

use App\Models\{Category, Transaction, User};
use Livewire\Attributes\On;
use Livewire\Component;

class TransactionFormModal extends Component
{
    public bool $show = false;
    public ?int $editingId = null;
    public string $type = 'expense';
    public string $name = '';
    public int|string $amount = '';
    public ?int $category_id = null;
    public string $transaction_date = '';
    public string $payment_method = 'Tunai';
    public bool $is_recurring = false;
    public string $recurring_frequency = 'bulanan';
    public string $note = '';

    #[On('open-tx-modal')]
    public function open(?int $id = null): void
    {
        $this->resetValidation();
        $this->editingId = $id;

        if ($id && $tx = Transaction::find($id)) {
            $this->type = $tx->type->value;
            $this->name = $tx->name;
            $this->amount = $tx->amount;
            $this->category_id = $tx->category_id;
            $this->transaction_date = $tx->transaction_date->toDateString();
            $this->payment_method = $tx->payment_method;
            $this->is_recurring = $tx->is_recurring;
            $this->recurring_frequency = $tx->recurring_frequency ?? 'bulanan';
            $this->note = $tx->note ?? '';
        } else {
            $this->reset(['name', 'amount', 'category_id', 'note', 'is_recurring']);
            $this->type = 'expense';
            $this->transaction_date = now()->toDateString();
            $this->payment_method = 'Tunai';
            $this->recurring_frequency = 'bulanan';
        }
        $this->show = true;
    }

    public function save(): void
    {
        $this->validate([
            'type'             => 'required|in:income,expense,transfer',
            'name'             => 'required|string|max:120',
            'amount'           => 'required|integer|min:1',
            'transaction_date' => 'required|date',
            'category_id'      => $this->type === 'transfer' ? 'nullable' : 'required|exists:categories,id',
        ]);

        $user = auth()->user() ?? User::firstOrFail();

        $payload = [
            'user_id'             => $user->id,
            'type'                => $this->type,
            'name'                => $this->name,
            'amount'              => (int) $this->amount,
            'category_id'         => $this->type === 'transfer' ? null : $this->category_id,
            'transaction_date'    => $this->transaction_date,
            'payment_method'      => $this->payment_method,
            'is_recurring'        => $this->type === 'income' ? $this->is_recurring : false,
            'recurring_frequency' => ($this->type === 'income' && $this->is_recurring) ? $this->recurring_frequency : null,
            'note'                => $this->note ?: null,
        ];

        $this->editingId
            ? Transaction::where('user_id', $user->id)->where('id', $this->editingId)->update($payload)
            : Transaction::create($payload);

        $this->show = false;
        $this->dispatch('transaction-saved');
        $this->dispatch('toast', message: 'Transaksi berhasil disimpan!');
    }

    public function render()
    {
        $categories = Category::where('type', $this->type === 'income' ? 'income' : 'expense')
            ->orderBy('group_name')->orderBy('name')->get();

        return view('livewire.transactions.transaction-form-modal', compact('categories'));
    }
}