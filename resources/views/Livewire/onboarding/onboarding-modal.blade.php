<div>
    @if ($show)
    <div class="fixed inset-0 z-50 bg-navy-900/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-slate-200 space-y-5">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-emerald-600 text-white flex items-center justify-center font-bold">A</div>
                    <div>
                        <h3 class="font-bold text-navy-900">Selamat Datang di AturDuit!</h3>
                        <p class="text-xs text-slate-500">Kenali Uangmu, Kendalikan Masa Depanmu.</p>
                    </div>
                </div>
                <button type="button" wire:click="$set('show', false)" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-400">✕</button>
            </div>

            <form wire:submit="saveProfile" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Panggilan</label>
                        <input type="text" wire:model="name" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Status</label>
                        <select wire:model="role" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white">
                            <option value="Mahasiswa">Mahasiswa</option>
                            <option value="Mahasiswa Magang">Mahasiswa Magang</option>
                            <option value="Mahasiswa Freelance">Mahasiswa Freelance</option>
                            <option value="Fresh Graduate">Fresh Graduate</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Saldo Awal Saat Ini (Rp)</label>
                        <input type="number" wire:model="initial_balance" min="0" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Pemasukan Berikutnya</label>
                        <input type="date" wire:model="next_income_date" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" />
                    </div>
                </div>

                <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-800 space-y-1">
                    <p class="font-semibold">Privasi & Keamanan Data</p>
                    <p>AturDuit tidak pernah meminta PIN atau password bank. Data tersimpan aman di database lokalmu.</p>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                    <button type="button" wire:click="useDemoData" class="px-3.5 py-2 rounded-xl text-xs font-semibold text-navy-800 bg-slate-100 hover:bg-slate-200 cursor-pointer">
                        Pakai Data Demo
                    </button>
                    <div class="flex gap-2">
                        <button type="button" wire:click="startEmpty" wire:confirm="Hapus data lama dan mulai dari nol?" class="px-3.5 py-2 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">
                            Mulai Kosong
                        </button>
                        <button type="submit" class="px-4 py-2 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white cursor-pointer">
                            Simpan Profil
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>