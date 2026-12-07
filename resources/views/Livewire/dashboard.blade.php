<div class="space-y-6">
    <!-- Hero Saldo & Safe-to-Spend -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 rounded-2xl p-6 bg-gradient-to-br from-navy-900 to-navy-800 text-white space-y-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs text-emerald-300 font-medium">Halo, {{ $user->name }} ({{ $user->role }})</p>
                    <h3 class="text-2xl sm:text-3xl font-extrabold mt-1">Rp{{ number_format($availableBalance, 0, ',', '.') }}</h3>
                    <p class="text-xs text-slate-300 mt-0.5">Total Saldo Tersedia Saat Ini</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                    {{ $sts['status']->value }}
                </span>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4 border-t border-white/10 text-xs">
                <div>
                    <p class="text-slate-300">Pemasukan Bulan Ini</p>
                    <p class="text-sm font-bold text-emerald-400 mt-0.5">Rp{{ number_format($monthTotals['total_income'], 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-slate-300">Pengeluaran Bulan Ini</p>
                    <p class="text-sm font-bold text-rose-300 mt-0.5">Rp{{ number_format($monthTotals['total_expense'], 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-slate-300">Net Cash Flow</p>
                    <p class="text-sm font-bold mt-0.5">Rp{{ number_format($monthTotals['net_cash_flow'], 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-slate-300">Sisa Anggaran</p>
                    <p class="text-sm font-bold mt-0.5">Rp{{ number_format($totalBudgetRem, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl p-6 bg-emerald-50 border border-emerald-200 flex flex-col justify-between space-y-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Safe-to-Spend Hari Ini</p>
                <p class="text-3xl font-extrabold text-navy-900 mt-2">Rp{{ number_format(max(0, $sts['daily_safe_to_spend']), 0, ',', '.') }}</p>
                <p class="text-xs text-slate-600 mt-1">Batas aman belanja untuk <strong>{{ $sts['days_until_income'] }} hari</strong> ke depan</p>
            </div>
            <div class="text-xs text-slate-600 space-y-1 pt-3 border-t border-emerald-200">
                <div class="flex justify-between"><span>Dana Fleksibel:</span><strong>Rp{{ number_format($sts['flexible_funds'], 0, ',', '.') }}</strong></div>
                <div class="flex justify-between"><span>Tagihan Jatuh Tempo:</span><strong class="text-rose-600">Rp{{ number_format($sts['unpaid_bills'], 0, ',', '.') }}</strong></div>
            </div>
        </div>
    </div>

    <!-- KPI Ringkas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs text-slate-500">Total Tabungan Terkumpul</p>
            <p class="text-xl font-bold text-navy-900 mt-1">Rp{{ number_format($totalSavings, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <p class="text-xs text-slate-500">Total Sisa Kewajiban / Utang</p>
            <p class="text-xl font-bold text-rose-600 mt-1">Rp{{ number_format($totalDebt, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Financial Insight -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-3">
        <h3 class="text-sm font-bold text-navy-900">Financial Insight Berbasis Data</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            @forelse ($insights as $ins)
                <div class="p-3 rounded-xl border text-xs {{ $ins['type'] === 'danger' ? 'bg-rose-50 border-rose-200 text-rose-800' : ($ins['type'] === 'warn' ? 'bg-amber-50 border-amber-200 text-amber-800' : 'bg-emerald-50 border-emerald-200 text-emerald-800') }}">
                    {{ $ins['text'] }}
                </div>
            @empty
                <div class="p-3 rounded-xl border bg-slate-50 text-xs text-slate-600">Mulai catat transaksi untuk melihat insight.</div>
            @endforelse
        </div>
    </div>

    <!-- Grafik Visualisasi -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Pemasukan & Pengeluaran (6 Bulan)</h3>
            <div class="relative h-64"><canvas id="chart-inc-exp"></canvas></div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <h3 class="text-sm font-bold text-navy-900 mb-3">Pengeluaran per Kategori (Bulan Ini)</h3>
            <div class="relative h-64"><canvas id="chart-cat-donut"></canvas></div>
        </div>
    </div>

    <script>
        document.addEventListener('livewire:navigated', () => {
            if (!window.Chart) return;
            const incEl = document.getElementById('chart-inc-exp');
            const catEl = document.getElementById('chart-cat-donut');
            if (!incEl || !catEl) return;

            if (window._aturDuitCharts) window._aturDuitCharts.forEach(c => c.destroy());
            window._aturDuitCharts = [
                new Chart(incEl, {
                    type: 'bar',
                    data: {
                        labels: @json($months),
                        datasets: [
                            { label: 'Pemasukan', data: @json($incSeries), backgroundColor: '#10B981', borderRadius: 6 },
                            { label: 'Pengeluaran', data: @json($expSeries), backgroundColor: '#0F172A', borderRadius: 6 }
                        ]
                    },
                    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
                }),
                new Chart(catEl, {
                    type: 'doughnut',
                    data: {
                        labels: @json($catExpenses->keys()->values()),
                        datasets: [{
                            data: @json($catExpenses->values()->values()),
                            backgroundColor: ['#059669', '#0F172A', '#3B82F6', '#F59E0B', '#EC4899', '#8B5CF6']
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right' } } }
                })
            ];
        });
    </script>
</div>