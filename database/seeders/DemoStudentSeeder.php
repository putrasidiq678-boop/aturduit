<?php

namespace Database\Seeders;

use App\Models\{Budget, Category, Debt, SavingsGoal, Transaction, User, WeeklyPlan};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoStudentSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'raka@aturduit.test'],
            [
                'name' => 'Raka Pratama',
                'password' => Hash::make('password'),
                'role' => 'Mahasiswa Semester 6',
                'initial_balance' => 450000,
                'next_income_date' => now()->addDays(14)->toDateString(),
                'mandatory_reserve' => 150000,
                'is_demo' => true,
                'onboarding_completed' => true,
            ]
        );

        $cat = fn(string $name) => Category::where('name', $name)->value('id');

        $transactions = [
            ['income', 'Uang Saku Bulanan', 1800000, 'Uang Saku', now()->subDays(5), true],
            ['income', 'Proyek Desain Poster BEM', 450000, 'Freelance', now()->subDays(2), false],
            ['expense', 'Bayar Kos Bulan Ini', 750000, 'Tempat Tinggal', now()->subDays(4), false],
            ['expense', 'Paket Data Internet', 75000, 'Internet', now()->subDays(3), false],
            ['expense', 'Makan & Minum Minggu 1', 240000, 'Makanan', now()->subDays(2), false],
            ['expense', 'Nongkrong & Kopi Tugas', 95000, 'Nongkrong', now()->subDays(1), false],
            ['transfer', 'Top Up E-Wallet dari Rekening', 200000, null, now()->subDays(1), false],
        ];

        foreach ($transactions as [$type, $name, $amount, $catName, $date, $rec]) {
            Transaction::create([
                'user_id' => $user->id,
                'category_id' => $catName ? $cat($catName) : null,
                'type' => $type,
                'name' => $name,
                'amount' => $amount,
                'transaction_date' => $date->toDateString(),
                'payment_method' => 'Transfer Bank',
                'is_recurring' => $rec,
                'recurring_frequency' => $rec ? 'bulanan' : null,
            ]);
        }

        foreach ([['Makanan', 600000], ['Tempat Tinggal', 750000], ['Nongkrong', 150000], ['Internet', 100000]] as [$c, $limit]) {
            Budget::firstOrCreate([
                'user_id' => $user->id, 'category_id' => $cat($c), 'period' => 'monthly',
            ], ['limit_amount' => $limit]);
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

        for ($w = 1; $w <= 4; $w++) {
            WeeklyPlan::create([
                'user_id' => $user->id, 'week_number' => $w,
                'label' => "Minggu $w", 'planned_budget' => 300000,
            ]);
        }
    }
}