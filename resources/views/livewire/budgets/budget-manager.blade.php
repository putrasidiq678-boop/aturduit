<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <p class="text-xs text-slate-500">Total Anggaran Direncanakan</p>
            <p class="text-xl font-bold text-navy-900 mt-1">Rp{{ number_format($totalLimit, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <p class="text-xs text-slate-500">Total Terpakai</p>
            <p class="text-xl font-bold text-rose-600 mt-1">Rp{{ number_format($totalSpent, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-4">
            <p class="text-xs text-slate-500">Sisa Anggaran</p>
            <p class="text-xl font-bold {{ $totalRemaining >= 0 ? 'text-emerald-600' : 'text-rose-600' }} mt-1">Rp{{ number_format($totalRemaining, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <h3 class="text-sm font-bold text-navy-900 mb-3">Atur Anggaran Kategori</h3>
        <form wire:submit="save" class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
                <select wire:model="category_id" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white">
                    <option value="">-- Pilih --</option>
                    @foreach ($expenseCategories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Batas (Rp)</label>
                <input type="number" wire:model="limit_amount" min="1000" step="1000" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" placeholder="500000" />
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Periode</label>
                <select wire:model="period" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white">
                    <option value="monthly">Bulanan</option>
                    <option value="weekly">Mingguan</option>
                </select>
            </div>
            <button type="submit" class="py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">Simpan Anggaran</button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach ($budgets as $b)
            <div wire:key="b-{{ $b['id'] }}" class="bg-white rounded-2xl border border-slate-200 p-5 space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="font-bold text-navy-900">{{ $b['category'] }} <span class="text-xs font-normal text-slate-400">({{ $b['period'] }})</span></h4>
                        <p class="text-xs text-slate-500">Terpakai Rp{{ number_format($b['spent'], 0, ',', '.') }} dari Rp{{ number_format($b['limit'], 0, ',', '.') }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $b['percentage'] > 100 ? 'bg-rose-100 text-rose-700' : ($b['percentage'] >= 80 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700') }}">{{ $b['status'] }}</span>
                        <button type="button" wire:click="delete({{ $b['id'] }})" class="text-xs text-rose-500 hover:underline">Hapus</button>
                    </div>
                </div>
                <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full {{ $b['percentage'] > 100 ? 'bg-rose-500' : ($b['percentage'] >= 80 ? 'bg-amber-500' : 'bg-emerald-500') }}" style="width: {{ min(100, $b['percentage']) }}%"></div>
                </div>
                <div class="flex justify-between text-xs">
                    <span class="font-medium {{ $b['remaining'] >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                        {{ $b['remaining'] >= 0 ? 'Sisa: Rp'.number_format($b['remaining'], 0, ',', '.') : 'Lebih: Rp'.number_format(abs($b['remaining']), 0, ',', '.') }}
                    </span>
                    <span class="text-slate-500">{{ $b['percentage'] }}%</span>
                </div>
            </div>
        @endforeach
    </div>
</div>