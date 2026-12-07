<form wire:submit="authenticate" class="space-y-4 text-sm">
    <div>
        <label class="block text-xs font-semibold mb-1">Email</label>
        <input type="email" wire:model="email" placeholder="raka@aturduit.test" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300" />
        @error('email') <span class="text-xs text-rose-600">{{ $message }}</span> @enderror
    </div>
    <div>
        <label class="block text-xs font-semibold mb-1">Kata Sandi</label>
        <input type="password" wire:model="password" placeholder="password" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300" />
    </div>
    <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold">Masuk</button>
    <p class="text-center text-xs text-slate-500">
        Belum punya akun? <a href="{{ route('register') }}" wire:navigate class="text-emerald-600 font-semibold hover:underline">Daftar sekarang</a>
    </p>
</form>