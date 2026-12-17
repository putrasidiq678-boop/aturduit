<div class="space-y-6">
    <!-- Rekap Harian, Mingguan, Bulanan -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <p class="text-xs text-slate-500">Pengeluaran Hari Ini</p>
            <p class="text-xl font-bold text-navy-900 mt-1">Rp{{ number_format($dailyExp, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <p class="text-xs text-slate-500">Pengeluaran 7 Hari Terakhir</p>
            <p class="text-xl font-bold text-navy-900 mt-1">Rp{{ number_format($weeklyExp, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <p class="text-xs text-slate-500">Pengeluaran Bulan Ini</p>
            <p class="text-xl font-bold text-rose-600 mt-1">Rp{{ number_format($monthlyExp, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Cari transaksi..." class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm" />
        <select wire:model.live="type" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white">
            <option value="all">Semua Jenis</option>
            <option value="income">Pemasukan</option>
            <option value="expense">Pengeluaran</option>
            <option value="transfer">Transfer Antar-Akun</option>
        </select>
        <select wire:model.live="categoryId" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white">
            <option value="all">Semua Kategori</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
        <select wire:model.live="period" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white">
            <option value="month">Bulan Ini</option>
            <option value="week">7 Hari Terakhir</option>
            <option value="today">Hari Ini</option>
            <option value="all">Semua Waktu</option>
        </select>
    </div>

    <!-- Tabel Transaksi -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Transaksi</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4 text-right">Nominal</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse ($transactions as $tx)
                        <tr wire:key="tx-{{ $tx->id }}" class="hover:bg-slate-50">
                            <td class="py-3 px-4 text-xs text-slate-500 whitespace-nowrap">{{ $tx->transaction_date->translatedFormat('d M Y') }}</td>
                            <td class="py-3 px-4">
                                <div class="font-semibold text-navy-900">{{ $tx->name }}</div>
                                <div class="text-[11px] text-slate-400">{{ $tx->payment_method }} {{ $tx->note ? '• '.$tx->note : '' }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-medium bg-slate-100 text-slate-700">
                                    {{ $tx->category?->name ?? 'Transfer' }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right font-bold whitespace-nowrap {{ $tx->type->value === 'income' ? 'text-emerald-600' : ($tx->type->value === 'expense' ? 'text-rose-600' : 'text-blue-600') }}">
                                {{ $tx->type->value === 'income' ? '+' : ($tx->type->value === 'expense' ? '-' : '⇄ ') }}Rp{{ number_format($tx->amount, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap space-x-2 text-xs">
                                <button type="button" wire:click="$dispatch('open-tx-modal', { id: {{ $tx->id }} })" class="text-navy-800 hover:underline font-medium">Edit</button>
                                <button type="button" wire:click="delete({{ $tx->id }})" wire:confirm="Hapus transaksi ini?" class="text-rose-600 hover:underline font-medium">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-10 text-center text-xs text-slate-400">Tidak ada transaksi pada filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $transactions->links() }}</div>
    </div>
</div>