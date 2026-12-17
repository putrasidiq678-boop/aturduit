<form wire:submit="register" class="space-y-4 text-sm">
    <div>
        <label class="block text-xs font-semibold mb-1">Nama Lengkap</label>
        <input type="text" wire:model="name" class="w-full px-3.5 py-2 rounded-xl border border-slate-300" />
        @error('name') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">Email</label>
        <input type="email" wire:model="email" class="w-full px-3.5 py-2 rounded-xl border border-slate-300" />
        @error('email') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
    </div>
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="block text-xs font-semibold mb-1">Status</label>
            <select wire:model="role" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white">
                <option value="Mahasiswa">Mahasiswa</option>
                <option value="Mahasiswa Magang">Mahasiswa Magang</option>
                <option value="Mahasiswa Freelance">Mahasiswa Freelance</option>
                <option value="Fresh Graduate">Fresh Graduate</option>
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold mb-1">Saldo Awal (Rp)</label>
            <input type="number" wire:model="initial_balance" min="0" class="w-full px-3 py-2 rounded-xl border border-slate-300" />
        </div>
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">Kata Sandi</label>
        <input type="password" wire:model="password" class="w-full px-3.5 py-2 rounded-xl border border-slate-300" />
        @error('password') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
    </div>
    <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold">Buat Akun</button>
    <p class="text-center text-xs text-slate-500">
        Sudah punya akun? <a href="{{ route('login') }}" wire:navigate class="text-emerald-600 font-semibold hover:underline">Masuk di sini</a>
    </p>
</form>