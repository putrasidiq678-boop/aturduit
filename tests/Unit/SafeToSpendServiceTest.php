<?php

namespace Tests\Unit;

use App\Models\{Debt, SavingsGoal, Transaction, User};
use App\Services\{FinancialSummaryService, SafeToSpendService};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SafeToSpendServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_safe_to_spend_formula_and_anti_double_counting(): void
    {
        $user = User::factory()->create([
            'initial_balance'   => 1000000,
            'mandatory_reserve' => 100000,
            'next_income_date'  => now()->addDays(20)->toDateString(),
        ]);

        $debt = Debt::create([
            'user_id' => $user->id, 'name' => 'Tagihan Kos', 'category' => 'Tagihan Listrik',
            'total_amount' => 200000, 'paid_amount' => 0, 'due_date' => now()->addDays(5)->toDateString(),
        ]);

        SavingsGoal::create([
            'user_id' => $user->id, 'name' => 'Dana Darurat', 'target_amount' => 1000000,
            'current_amount' => 0, 'routine_contribution' => 100000,
        ]);

        $service = new SafeToSpendService(new FinancialSummaryService());
        $res1 = $service->calculate($user, now());

        // 1.000.000 - 200.000 - 100.000 - 100.000 = 600.000 / 20 = 30.000
        $this->assertSame(600000, $res1['flexible_funds']);
        $this->assertSame(30000, $res1['daily_safe_to_spend']);

        // Simulasi bayar tagihan Rp200.000: paid_amount naik & expense tercatat
        $debt->update(['paid_amount' => 200000]);
        Transaction::create([
            'user_id' => $user->id, 'type' => 'expense', 'name' => 'Bayar Tagihan Kos',
            'amount' => 200000, 'transaction_date' => now()->toDateString(),
        ]);

        $res2 = $service->calculate($user->fresh(), now());
        // Saldo turun jadi 800.000 dan unpaidBills turun jadi 0 -> Dana Fleksibel tetap 600.000 (anti double-counting)
        $this->assertSame(600000, $res2['flexible_funds']);
        $this->assertSame(30000, $res2['daily_safe_to_spend']);
    }
}