<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\{Layout, Title};
use Livewire\Component;

#[Layout('layouts.guest')]
#[Title('Masuk — AturDuit')]
class Login extends Component
{
    public string $email = '';
    public string $password = '';

    public function authenticate(): void
    {
        $credentials = $this->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, true)) {
            session()->regenerate();
            $this->redirectRoute('dashboard', navigate: true);
            return;
        }

        $this->addError('email', 'Email atau kata sandi salah.');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}