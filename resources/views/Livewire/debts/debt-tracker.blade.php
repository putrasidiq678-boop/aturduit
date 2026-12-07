<div class="space-y-6">
    <div class="rounded-2xl bg-navy-900 text-white p-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-xs text-slate-300">Total Sisa Kewajiban & Tagihan</p>
            <p class="text-2xl font-extrabold mt-0.5">Rp{{ number_format($totalRemain, 0, ',', '.') }}</p>
        </div>
        <p class="text-xs text-emerald-300 max-w-md">Prioritaskan pelunasan tagihan jatuh tempo terdekat dan hindari mengambil pinjaman atau paylater konsumtif baru.</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <h3 class="text-sm font-bold text-navy-900 mb-3">Tambah Kewajiban / Tagihan</h3>
        <form wire:submit="createDebt" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <div>
                <label class="block text-xs font-semibold mb-1">Nama Kewajiban</label>
                <input type="text" wire:model="name" placeholder="Tagihan Internet / Kos" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Kategori</label>
                <select wire:model="category" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white">
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->value }}">{{ $cat->value }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Nominal Total (Rp)</label>
                <input type="number" wire:model="total_amount" min="1000" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Jatuh Tempo</label>
                <input type="date" wire:model="due_date" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            </div>
            <button type="submit" class="py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">Simpan Tagihan</button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse ($debts as $d)
            @php $rem = $d->remainingAmount(); @endphp
            <div wire:key="debt-{{ $d->id }}" class="bg-white rounded-2xl border border-slate-200 p-5 space-y-3">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-slate-100">{{ $d->category }}</span>
                        <h4 class="font-bold text-navy-900 mt-1">{{ $d->name }}</h4>
                        <p class="text-xs text-slate-500">Jatuh tempo: {{ $d->due_date->translatedFormat('d M Y') }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $rem === 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                            {{ $rem === 0 ? 'Lunas' : 'Belum Lunas' }}
                        </span>
                        <button type="button" wire:click="deleteDebt({{ $d->id }})" class="text-xs text-rose-500 hover:underline">Hapus</button>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-2 text-xs bg-slate-50 p-3 rounded-xl">
                    <div><p class="text-slate-400">Total</p><strong>Rp{{ number_format($d->total_amount, 0, ',', '.') }}</strong></div>
                    <div><p class="text-slate-400">Dibayar</p><strong class="text-emerald-600">Rp{{ number_format($d->paid_amount, 0, ',', '.') }}</strong></div>
                    <div><p class="text-slate-400">Sisa</p><strong class="text-rose-600">Rp{{ number_format($rem, 0, ',', '.') }}</strong></div>
                </div>
                @if ($rem > 0)
                    <div class="flex gap-2 pt-1">
                        <input type="number" wire:model="payAmounts.{{ $d->id }}" min="1000" max="{{ $rem }}" placeholder="{{ $rem }}" class="flex-1 px-3 py-1.5 rounded-xl border border-slate-300 text-xs" />
                        <button type="button" wire:click="pay({{ $d->id }})" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-semibold">Bayar</button>
                    </div>
                @endif
            </div>
        @empty
            <div class="md:col-span-2 bg-white rounded-2xl border border-slate-200 p-8 text-center text-xs text-slate-400">Tidak ada kewajiban atau tagihan aktif.</div>
        @endforelse
    </div>
</div>