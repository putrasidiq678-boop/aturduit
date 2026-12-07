<div>
    @if ($show)
    <div class="fixed inset-0 z-50 bg-navy-900/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 space-y-4 shadow-xl">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-navy-900">{{ $editingId ? 'Edit Transaksi' : 'Catat Transaksi Baru' }}</h3>
                <button type="button" wire:click="$set('show', false)" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <form wire:submit="save" class="space-y-4">
                <div class="grid grid-cols-3 gap-2 p-1 bg-slate-100 rounded-xl text-xs font-semibold">
                    @foreach (['expense' => 'Pengeluaran', 'income' => 'Pemasukan', 'transfer' => 'Transfer'] as $val => $lbl)
                        <button type="button" wire:click="$set('type', '{{ $val }}')"
                                class="py-2 rounded-lg {{ $type === $val ? 'bg-white shadow-sm text-emerald-700' : 'text-slate-600' }}">
                            {{ $lbl }}
                        </button>
                    @endforeach
                </div>

                <div>
                    <label class="block text-xs font-semibold mb-1">Nama Transaksi</label>
                    <input type="text" wire:model="name" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm" placeholder="Contoh: Makan siang" />
                    @error('name') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold mb-1">Nominal (Rp)</label>
                        <input type="number" wire:model="amount" min="1" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm" />
                        @error('amount') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold mb-1">Tanggal</label>
                        <input type="date" wire:model="transaction_date" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm" />
                    </div>
                </div>

                @if ($type !== 'transfer')
                <div>
                    <label class="block text-xs font-semibold mb-1">Kategori</label>
                    <select wire:model="category_id" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->group_name ? "[$cat->group_name] " : '' }}{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                </div>
                @endif

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('show', false)" class="px-4 py-2 rounded-xl text-sm text-slate-600 hover:bg-slate-100">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-700 text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>