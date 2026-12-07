<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class DefaultCategorySeeder extends Seeder
{
    public function run(): void
    {
        $income = ['Uang Saku', 'Beasiswa', 'Gaji', 'Freelance', 'Bisnis', 'Hadiah', 'Lainnya'];
        foreach ($income as $name) {
            Category::firstOrCreate([
                'user_id' => null, 'type' => 'income', 'group_name' => 'Pemasukan', 'name' => $name,
            ], ['is_default' => true]);
        }

        $expenseGroups = [
            'Kebutuhan' => ['Makanan', 'Transportasi', 'Tempat Tinggal', 'Pendidikan', 'Internet', 'Kebutuhan Kesehatan'],
            'Keinginan' => ['Hiburan', 'Nongkrong', 'Belanja', 'Game', 'Langganan Digital'],
            'Keuangan'  => ['Tabungan', 'Dana Darurat', 'Pembayaran Utang', 'Investasi'],
        ];

        foreach ($expenseGroups as $group => $items) {
            foreach ($items as $name) {
                Category::firstOrCreate([
                    'user_id' => null, 'type' => 'expense', 'group_name' => $group, 'name' => $name,
                ], ['is_default' => true]);
            }
        }
    }
}