<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
        <div class="flex gap-1.5 bg-white p-1 rounded-xl border border-slate-200">
            @foreach (['harian', 'mingguan', 'bulanan', 'tahunan'] as $p)
                <button type="button" wire:click="$set('period', '{{ $p }}')"
                        class="px-3 py-1.5 rounded-lg text-xs font-semibold capitalize {{ $period === $p ? 'bg-emerald-600 text-white' : 'text-slate-600' }}">
                    {{ $p }}
                </button>
            @endforeach
        </div>
        <div class="flex gap-2">
            <button type="button" wire:click="exportCsv" class="px-3.5 py-2 rounded-xl bg-white border border-slate-300 text-xs font-semibold">Export CSV</button>
            <button type="button" onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-navy-900 text-white text-xs font-semibold">Print / PDF</button>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <h3 class="font-bold text-navy-900">Laporan Keuangan ({{ strtoupper($period) }})</h3>
        <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 text-sm">
            <div><p class="text-xs text-slate-500">Pemasukan</p><strong class="text-emerald-600">Rp{{ number_format($totals['total_income'], 0, ',', '.') }}</strong></div>
            <div><p class="text-xs text-slate-500">Pengeluaran</p><strong class="text-rose-600">Rp{{ number_format($totals['total_expense'], 0, ',', '.') }}</strong></div>
            <div><p class="text-xs text-slate-500">Net Cash Flow</p><strong>Rp{{ number_format($totals['net_cash_flow'], 0, ',', '.') }}</strong></div>
            <div><p class="text-xs text-slate-500">Total Tabungan</p><strong>Rp{{ number_format($totalSavings, 0, ',', '.') }}</strong></div>
            <div><p class="text-xs text-slate-500">Sisa Utang</p><strong class="text-rose-600">Rp{{ number_format($totalDebt, 0, ',', '.') }}</strong></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h3 class="font-bold text-navy-900">Prediksi Arus Kas (Cashflow Forecast)</h3>
            <span class="text-[11px] px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200">Estimasi berdasarkan data & asumsi pengguna</span>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                <p class="text-xs text-slate-500">Prediksi Saldo 7 Hari</p>
                <p class="text-xl font-bold mt-1 {{ $forecast7 >= 0 ? 'text-navy-900' : 'text-rose-600' }}">Rp{{ number_format($forecast7, 0, ',', '.') }}</p>
            </div>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                <p class="text-xs text-slate-500">Prediksi Saldo 30 Hari</p>
                <p class="text-xl font-bold mt-1 {{ $forecast30 >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">Rp{{ number_format($forecast30, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
        <h3 class="font-bold text-navy-900">Ringkasan Kesehatan Keuangan</h3>
        <div class="divide-y divide-slate-100">
            @foreach ($health as $h)
                <div class="py-2.5 flex items-center justify-between text-sm">
                    <span>{{ $h['label'] }}</span>
                    <span class="px-3 py-0.5 rounded-full text-xs font-semibold {{ $h['status'] === 'Baik' ? 'bg-emerald-100 text-emerald-800' : ($h['status'] === 'Perlu Perhatian' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600') }}">{{ $h['status'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>