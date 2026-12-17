<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <h3 class="font-bold text-navy-900">Profil & Saldo Awal</h3>
        <form wire:submit="saveProfile" class="space-y-3 text-sm">
            <div><label class="block text-xs font-semibold mb-1">Nama</label><input type="text" wire:model="name" class="w-full px-3 py-2 rounded-xl border border-slate-300" /></div>
            <div><label class="block text-xs font-semibold mb-1">Peran</label><input type="text" wire:model="role" class="w-full px-3 py-2 rounded-xl border border-slate-300" /></div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="block text-xs font-semibold mb-1">Saldo Awal (Rp)</label><input type="number" wire:model="initial_balance" min="0" class="w-full px-3 py-2 rounded-xl border border-slate-300" /></div>
                <div><label class="block text-xs font-semibold mb-1">Pemasukan Berikutnya</label><input type="date" wire:model="next_income_date" class="w-full px-3 py-2 rounded-xl border border-slate-300" /></div>
            </div>
            <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 text-white text-xs font-semibold">Simpan Profil</button>
        </form>
    </div>

    <div class="space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
            <h3 class="font-bold text-navy-900">Tambah Kategori Pengeluaran Khusus</h3>
            <form wire:submit="addCategory" class="flex gap-2 text-sm">
                <select wire:model="newCatGroup" class="px-3 py-2 rounded-xl border border-slate-300 bg-white">
                    <option value="Kebutuhan">Kebutuhan</option>
                    <option value="Keinginan">Keinginan</option>
                    <option value="Keuangan">Keuangan</option>
                </select>
                <input type="text" wire:model="newCatName" placeholder="Nama kategori..." class="flex-1 px-3 py-2 rounded-xl border border-slate-300" />
                <button type="submit" class="px-4 py-2 rounded-xl bg-navy-900 text-white text-xs font-semibold">Tambah</button>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3">
            <h3 class="font-bold text-navy-900">Privasi & Reset Data</h3>
            <p class="text-xs text-slate-500">AturDuit tidak menyimpan PIN atau kredensial perbankan. Data tersimpan aman di database MySQL lokalmu.</p>
            <button type="button" wire:click="resetData" wire:confirm="Yakin ingin menghapus semua transaksi, anggaran, tabungan, dan tagihan?" class="px-4 py-2 rounded-xl bg-rose-50 text-rose-700 border border-rose-200 text-xs font-semibold">Reset Semua Data</button>
        </div>
    </div>
</div>