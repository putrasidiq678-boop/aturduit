<div>
    @if ($show)
    <div class="fixed inset-0 z-50 bg-navy-900/50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto p-6 space-y-4 shadow-xl border border-slate-200">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-navy-900">{{ $editingId ? 'Edit Transaksi' : 'Catat Transaksi Baru' }}</h3>
                <button type="button" wire:click="$set('show', false)" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>

            <form wire:submit="save" class="space-y-4">
                <div class="grid grid-cols-3 gap-2 p-1 bg-slate-100 rounded-xl text-xs font-semibold">
                    @foreach (['expense' => 'Pengeluaran', 'income' => 'Pemasukan', 'transfer' => 'Transfer Akun'] as $val => $lbl)
                        <button type="button" wire:click="$set('type', '{{ $val }}')"
                                class="py-2 rounded-lg transition {{ $type === $val ? 'bg-white shadow-sm text-emerald-700' : 'text-slate-600' }}">
                            {{ $lbl }}
                        </button>
                    @endforeach
                </div>

                @if ($type === 'transfer')
                    <div class="p-3 rounded-xl bg-blue-50 border border-blue-200 text-xs text-blue-800">
                        Transfer antar-akun (misal: Rekening ke E-Wallet) tidak dihitung sebagai pemasukan atau pengeluaran baru.
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Transaksi *</label>
                    <input type="text" wire:model="name" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm" placeholder="Contoh: Makan siang / Uang saku" />
                    @error('name') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nominal (Rp) *</label>
                        <input type="number" wire:model="amount" min="1" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm" placeholder="25000" />
                        @error('amount') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal *</label>
                        <input type="date" wire:model="transaction_date" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @if ($type !== 'transfer')
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori *</label>
                            <select wire:model="category_id" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->group_name ? "[$cat->group_name] " : '' }}{{ $cat->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
                        </div>
                    @endif
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Metode / Sumber</label>
                        <select wire:model="payment_method" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-white">
                            <option value="Tunai">Tunai</option>
                            <option value="QRIS / E-Wallet">QRIS / E-Wallet</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="Kartu Debit">Kartu Debit</option>
                        </select>
                    </div>
                </div>

                @if ($type === 'income')
                    <div class="grid grid-cols-2 gap-3 p-3 rounded-xl bg-emerald-50 border border-emerald-100 items-center">
                        <label class="flex items-center gap-2 text-xs font-medium text-slate-700 cursor-pointer">
                            <input type="checkbox" wire:model.live="is_recurring" class="rounded text-emerald-600" />
                            Pemasukan Rutin
                        </label>
                        @if ($is_recurring)
                            <select wire:model="recurring_frequency" class="px-3 py-1.5 rounded-lg border border-slate-300 text-xs bg-white">
                                <option value="bulanan">Bulanan</option>
                                <option value="mingguan">Mingguan</option>
                                <option value="tanggal-tertentu">Tanggal Tertentu</option>
                            </select>
                        @endif
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Opsional</label>
                    <textarea wire:model="note" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 text-sm" placeholder="Tambahkan detail singkat..."></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="$set('show', false)" class="px-4 py-2 rounded-xl text-sm text-slate-600 hover:bg-slate-100 cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl text-sm font-semibold bg-emerald-600 hover:bg-emerald-700 text-white cursor-pointer">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>