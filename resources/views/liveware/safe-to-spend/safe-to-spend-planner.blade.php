<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-xs font-bold uppercase text-emerald-600">Safe-to-Spend Harian</span>
                    <h3 class="text-2xl font-extrabold text-navy-900">Rp{{ number_format(max(0, $sts['daily_safe_to_spend']), 0, ',', '.') }} <span class="text-sm font-normal text-slate-500">/ hari</span></h3>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">{{ $sts['status']->value }}</span>
            </div>

            <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200 space-y-2 text-sm">
                <div class="flex justify-between"><span>Saldo Tersedia</span><strong>Rp{{ number_format($sts['available_balance'], 0, ',', '.') }}</strong></div>
                <div class="flex justify-between text-rose-600"><span>(-) Kewajiban Belum Dibayar</span><span>- Rp{{ number_format($sts['unpaid_bills'], 0, ',', '.') }}</span></div>
                <div class="flex justify-between text-amber-700"><span>(-) Tabungan Belum Dialokasikan</span><span>- Rp{{ number_format($sts['unallocated_savings'], 0, ',', '.') }}</span></div>
                <div class="flex justify-between text-slate-600"><span>(-) Cadangan Pengeluaran Wajib</span><span>- Rp{{ number_format($sts['mandatory_reserve'], 0, ',', '.') }}</span></div>
                <div class="pt-2 border-t border-slate-200 flex justify-between font-extrabold text-base">
                    <span>(=) Dana Fleksibel ({{ $sts['days_until_income'] }} hari)</span>
                    <span class="{{ $sts['flexible_funds'] >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">Rp{{ number_format($sts['flexible_funds'], 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h3 class="text-sm font-bold text-navy-900">Sesuaikan Parameter</h3>
            <form wire:submit="updateParameters" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold mb-1">Tanggal Pemasukan Berikutnya</label>
                    <input type="date" wire:model="next_income_date" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm" />
                </div>
                <div>
                    <label class="block text-xs font-semibold mb-1">Cadangan Pengeluaran Wajib (Rp)</label>
                    <input type="number" wire:model="mandatory_reserve" min="0" step="10000" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm" />
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">Perbarui Estimasi</button>
            </form>
        </div>
    </div>

    <!-- Weekly Planner -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <h3 class="text-base font-bold text-navy-900">Weekly Financial Planner</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($weeklyPlans as $wp)
                @php
                    $actual = $actuals[$wp->week_number] ?? 0;
                    $rem = $wp->planned_budget - $actual;
                @endphp
                <div wire:key="wp-{{ $wp->id }}" class="p-4 rounded-2xl border border-slate-200 space-y-3">
                    <div class="font-bold text-xs text-navy-900">{{ $wp->label }}</div>
                    <div class="text-xs space-y-1">
                        <div class="flex justify-between"><span>Rencana:</span><strong>Rp{{ number_format($wp->planned_budget, 0, ',', '.') }}</strong></div>
                        <div class="flex justify-between"><span>Aktual:</span><strong class="text-rose-600">Rp{{ number_format($actual, 0, ',', '.') }}</strong></div>
                        <div class="flex justify-between"><span>Sisa:</span><strong class="{{ $rem >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">Rp{{ number_format($rem, 0, ',', '.') }}</strong></div>
                    </div>
                    <div class="flex gap-2 pt-2 border-t border-slate-100">
                        <input type="number" wire:model="weeklyBudgets.{{ $wp->id }}" min="0" step="10000" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs" />
                        <button type="button" wire:click="saveWeek({{ $wp->id }})" class="px-3 py-1.5 rounded-lg bg-navy-900 text-white text-xs font-medium">Ubah</button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>