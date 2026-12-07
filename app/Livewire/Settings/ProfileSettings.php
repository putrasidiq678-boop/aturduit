<?php

namespace App\Livewire\Settings;

use App\Models\{Category, User};
use Livewire\Attributes\{Layout, Title};
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Pengaturan — AturDuit')]
class ProfileSettings extends Component
{
    public string $name = '';
    public string $role = '';
    public int $initial_balance = 0;
    public string $next_income_date = '';
    public string $newCatGroup = 'Kebutuhan';
    public string $newCatName = '';

    public function mount(): void
    {
        $user = auth()->user() ?? User::firstOrFail();
        $this->name = $user->name;
        $this->role = $user->role;
        $this->initial_balance = (int) $user->initial_balance;
        $this->next_income_date = $user->next_income_date?->toDateString() ?? now()->addDays(14)->toDateString();
    }

    public function saveProfile(): void
    {
        $this->validate([
            'name' => 'required|string|max:100',
            'role' => 'required|string|max:100',
            'initial_balance' => 'required|integer|min:0',
            'next_income_date' => 'required|date',
        ]);

        $user = auth()->user() ?? User::firstOrFail();
        $user->update([
            'name' => $this->name, 'role' => $this->role,
            'initial_balance' => $this->initial_balance, 'next_income_date' => $this->next_income_date,
        ]);
        $this->dispatch('toast', message: 'Profil keuangan disimpan!');
    }

    public function addCategory(): void
    {
        $this->validate(['newCatName' => 'required|string|max:60']);
        $user = auth()->user() ?? User::firstOrFail();
        Category::create([
            'user_id' => $user->id, 'type' => 'expense',
            'group_name' => $this->newCatGroup, 'name' => $this->newCatName, 'is_default' => false,
        ]);
        $this->reset('newCatName');
        $this->dispatch('toast', message: 'Kategori khusus ditambahkan!');
    }

    public function resetData(): void
    {
        $user = auth()->user() ?? User::firstOrFail();
        $user->transactions()->delete();
        $user->budgets()->delete();
        $user->savingsGoals()->delete();
        $user->debts()->delete();
        $user->update(['initial_balance' => 0, 'is_demo' => false]);
        $this->initial_balance = 0;
        $this->dispatch('toast', message: 'Seluruh data transaksi & rencana telah direset.');
    }

    public function render()
    {
        return view('livewire.settings.profile-settings');
    }
}