<?php

namespace App\Livewire\Onboarding;

use App\Models\{Budget, Category, Debt, SavingsGoal, Transaction, User};
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class OnboardingModal extends Component
{
    public bool $show = false;
    public string $name = '';
    public string $role = 'Mahasiswa';
    public int|string $initial_balance = 0;
    public string $next_income_date = '';

    public function mount(): void
    {
        $user = auth()->user() ?? User::first();
        if ($user && !$user->onboarding_completed) {
            $this->open();
        }
    }

    #[On('open-onboarding-modal')]
    public function open(): void
    {
        $user = auth()->user() ?? User::firstOrFail();
        $this->name = $user->name;
        $this->role = $user->role ?: 'Mahasiswa';
        $this->initial_balance = (int) $user->initial_balance;
        $this->next_income_date = $user->next_income_date?->toDateString() ?? now()->addDays(15)->toDateString();
        $this->show = true;
    }

    public function saveProfile(): void
    {
        $this->validate([
            'name'             => 'required|string|max:100',
            'role'             => 'required|string|max:100',
            'initial_balance'  => 'required|integer|min:0',
            'next_income_date' => 'required|date',
        ]);

        $user = auth()->user() ?? User::firstOrFail();
        $user->update([
            'name'                 => $this->name,
            'role'                 => $this->role,
            'initial_balance'      => (int) $this->initial_balance,
            'next_income_date'     => $this->next_income_date,
            'is_demo'              => false,
            'onboarding_completed' => true,
        ]);

        $this->show = false;
        $this->dispatch('transaction-saved');
        $this->dispatch('toast', message: 'Profil keuangan disimpan!');
    }

    public function startEmpty(): void
    {
        $user = auth()->user() ?? User::firstOrFail();

        DB::transaction(function () use ($user) {
            $user->transactions()->delete();
            $user->budgets()->delete();
            $user->savingsGoals()->delete();
            $user->debts()->delete();
            $user->update([
                'initial_balance'      => 0,
                'mandatory_reserve'    => 0,
                'is_demo'              => false,
                'onboarding_completed' => true,
            ]);
        });

        $this->show = false;
        $this->dispatch('transaction-saved');
        $this->dispatch('toast', message: 'Akun bersih siap digunakan!');
    }

    public function useDemoData(): void
    {
        $user = auth()->user() ?? User::firstOrFail();
        $cat = fn (string $name) => Category::where('name', $name)->value('id');

        DB::transaction(function () use ($user, $cat) {
            $user->transactions()->delete();
            $user->budgets()->delete();
            $user->savingsGoals()->delete();
            $user->debts()->delete();

            $user->update([
                'initial_balance'      => 450000,
                'next_income_date'     => now()->addDays(14)->toDateString(),
                'mandatory_reserve'    => 150000,
                'is_demo'              => true,
                'onboarding_completed' => true,
            ]);

            foreach ([
                ['income', 'Uang Saku Bulanan', 1800000, 'Uang Saku', now()->subDays(5), true],
                ['income', 'Proyek Desain Poster BEM', 450000, 'Freelance', now()->subDays(2), false],
                ['expense', 'Bayar Kos Bulan Ini', 750000, 'Tempat Tinggal', now()->subDays(4), false],
                ['expense', 'Paket Data Internet', 75000, 'Internet', now()->subDays(3), false],
                ['expense', 'Makan & Minum Minggu 1', 240000, 'Makanan', now()->subDays(2), false],
                ['expense', 'Nongkrong & Kopi Tugas', 95000, 'Nongkrong', now()->subDays(1), false],
            ] as [$type, $txName, $amount, $catName, $date, $rec]) {
                Transaction::create([
                    'user_id'             => $user->id,
                    'category_id'         => $cat($catName),
                    'type'                => $type,
                    'name'                => $txName,
                    'amount'              => $amount,
                    'transaction_date'    => $date->toDateString(),
                    'payment_method'      => 'Transfer Bank',
                    'is_recurring'        => $rec,
                    'recurring_frequency' => $rec ? 'bulanan' : null,
                ]);
            }

            foreach ([['Makanan', 600000], ['Tempat Tinggal', 750000], ['Nongkrong', 150000], ['Internet', 100000]] as [$c, $limit]) {
                Budget::create(['user_id' => $user->id, 'category_id' => $cat($c), 'period' => 'monthly', 'limit_amount' => $limit]);
            }

            SavingsGoal::create([
                'user_id' => $user->id, 'name' => 'Upgrade Laptop Kuliah',
                'target_amount' => 6000000, 'current_amount' => 2400000,
                'routine_contribution' => 300000, 'priority' => 'tinggi',
            ]);

            Debt::create([
                'user_id' => $user->id, 'name' => 'Tagihan Listrik & Air Kos',
                'category' => 'Tagihan Listrik', 'total_amount' => 120000,
                'paid_amount' => 0, 'due_date' => now()->addDays(5)->toDateString(),
            ]);
        });

        $this->show = false;
        $this->dispatch('transaction-saved');
        $this->dispatch('toast', message: 'Mode Demo aktif!');
    }

    public function render()
    {
        return view('livewire.onboarding.onboarding-modal');
    }
}