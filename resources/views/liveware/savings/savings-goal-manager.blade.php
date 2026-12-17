<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <h3 class="text-sm font-bold text-navy-900 mb-3">Tambah Target Tabungan</h3>
        <form wire:submit="createGoal" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <div>
                <label class="block text-xs font-semibold mb-1">Nama Target</label>
                <input type="text" wire:model="name" placeholder="Laptop / Dana Darurat" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Target (Rp)</label>
                <input type="number" wire:model="target_amount" min="1000" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Saldo Awal (Rp)</label>
                <input type="number" wire:model="current_amount" min="0" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            </div>
            <div>
                <label class="block text-xs font-semibold mb-1">Rutin/Bulan (Rp)</label>
                <input type="number" wire:model="routine_contribution" min="0" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" />
            </div>
            <button type="submit" class="py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">Tambah Target</button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse ($goals as $g)
            @php $pct = $g->progressPercentage(); @endphp
            <div wire:key="sg-{{ $g->id }}" class="bg-white rounded-2xl border border-slate-200 p-5 space-y-4">
                <div class="flex items-start justify-between">
                    <div>
                        <h4 class="font-bold text-navy-900">{{ $g->name }}</h4>
                        <p class="text-xs text-slate-500">Kontribusi rutin: Rp{{ number_format($g->routine_contribution, 0, ',', '.') }}/bln</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold {{ $g->is_achieved ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-50 text-blue-700' }}">
                            {{ $g->is_achieved ? 'Tercapai' : 'Berjalan' }}
                        </span>
                        <button type="button" wire:click="deleteGoal({{ $g->id }})" class="text-xs text-rose-500 hover:underline">Hapus</button>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs mb-1">
                        <strong>Rp{{ number_format($g->current_amount, 0, ',', '.') }}</strong>
                        <span class="text-slate-500">Target Rp{{ number_format($g->target_amount, 0, ',', '.') }} ({{ $pct }}%)</span>
                    </div>
                    <div class="w-full h-3 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full bg-emerald-500" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
                <div class="flex gap-2 pt-2 border-t border-slate-100">
                    <input type="number" wire:model="depositAmounts.{{ $g->id }}" min="1000" step="10000" placeholder="Nominal setor (Rp)" class="flex-1 px-3 py-1.5 rounded-xl border border-slate-300 text-xs" />
                    <button type="button" wire:click="deposit({{ $g->id }})" class="px-3.5 py-1.5 rounded-xl bg-navy-900 text-white text-xs font-semibold">+ Setor</button>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 bg-white rounded-2xl border border-slate-200 p-8 text-center text-xs text-slate-400">Belum ada target tabungan.</div>
        @endforelse
    </div>
</div>