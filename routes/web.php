<?php

use App\Livewire\Auth\{Login, Register};
use App\Livewire\Budgets\BudgetManager;
use App\Livewire\Dashboard;
use App\Livewire\Debts\DebtTracker;
use App\Livewire\Literacy\FinancialLiteracy;
use App\Livewire\Reports\FinancialReport;
use App\Livewire\SafeToSpend\SafeToSpendPlanner;
use App\Livewire\Savings\SavingsGoalManager;
use App\Livewire\Settings\ProfileSettings;
use App\Livewire\Transactions\TransactionIndex;
use Illuminate\Support\Facades\{Auth, Route};

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
})->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', Dashboard::class)->name('dashboard');
    Route::get('/transaksi', TransactionIndex::class)->name('transaksi');
    Route::get('/anggaran', BudgetManager::class)->name('anggaran');
    Route::get('/safe-to-spend', SafeToSpendPlanner::class)->name('safe-to-spend');
    Route::get('/tabungan', SavingsGoalManager::class)->name('tabungan');
    Route::get('/utang', DebtTracker::class)->name('utang');
    Route::get('/laporan', FinancialReport::class)->name('laporan');
    Route::get('/literasi', FinancialLiteracy::class)->name('literasi');
    Route::get('/pengaturan', ProfileSettings::class)->name('pengaturan');
});