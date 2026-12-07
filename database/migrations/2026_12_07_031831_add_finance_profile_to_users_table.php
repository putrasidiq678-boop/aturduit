<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('Mahasiswa')->after('email');
            $table->unsignedBigInteger('initial_balance')->default(0)->after('role');
            $table->date('next_income_date')->nullable()->after('initial_balance');
            $table->unsignedBigInteger('mandatory_reserve')->default(0)->after('next_income_date');
            $table->unsignedTinyInteger('period_start_day')->default(1)->after('mandatory_reserve');
            $table->string('currency', 10)->default('IDR')->after('period_start_day');
            $table->boolean('is_demo')->default(false)->after('currency');
            $table->boolean('onboarding_completed')->default(false)->after('is_demo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role', 'initial_balance', 'next_income_date',
                'mandatory_reserve', 'period_start_day', 'currency',
                'is_demo', 'onboarding_completed',
            ]);
        });
    }
};
