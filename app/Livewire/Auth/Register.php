<?php

namespace App\Livewire\Auth;

use App\Models\{User, WeeklyPlan};
use Illuminate\Support\Facades\{Auth, Hash};
use Livewire\Attributes\{Layout, Title};
use Livewire\Component;

#[Layout('layouts.guest')]
#[Title('Daftar — AturDuit')]
class Register extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $role = 'Mahasiswa';
    public int $initial_balance = 0;

    public function register(): void
    {
        $this->validate([
            'name'            => 'required|string|max:100',
            'email'           => 'required|email|unique:users,email',
            'password'        => 'required|min:6',
            'initial_balance' => 'required|integer|min:0',
        ]);

        $user = User::create([
            'name'                 => $this->name,
            'email'                => $this->email,
            'password'             => Hash::make($this->password),
            'role'                 => $this->role,
            'initial_balance'      => $this->initial_balance,
            'next_income_date'     => now()->addDays(14)->toDateString(),
            'onboarding_completed' => true,
        ]);

        for ($w = 1; $w <= 4; $w++) {
            WeeklyPlan::create([
                'user_id' => $user->id, 'week_number' => $w,
                'label' => "Minggu $w", 'planned_budget' => 300000,
            ]);
        }

        Auth::login($user);
        session()->regenerate();
        $this->redirectRoute('dashboard', navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}