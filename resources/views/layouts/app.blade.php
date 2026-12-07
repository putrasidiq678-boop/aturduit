<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'AturDuit — Personal Finance Assistant' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-slate-50 text-navy-900 font-sans antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Sidebar Desktop -->
        <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 bg-white border-r border-slate-200 z-30">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-600 to-navy-900 flex items-center justify-center text-white font-bold text-lg">A</div>
                <div>
                    <h1 class="text-lg font-bold text-navy-900 leading-tight">AturDuit</h1>
                    <p class="text-[11px] text-slate-500">Kenali Uangmu</p>
                </div>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto text-sm">
                @php
                    $menus = [
                        ['route' => 'dashboard', 'label' => 'Dashboard'],
                        ['route' => 'transaksi', 'label' => 'Transaksi'],
                        ['route' => 'anggaran', 'label' => 'Anggaran'],
                        ['route' => 'safe-to-spend', 'label' => 'Safe-to-Spend'],
                        ['route' => 'tabungan', 'label' => 'Tujuan Tabungan'],
                        ['route' => 'utang', 'label' => 'Utang & Tagihan'],
                        ['route' => 'laporan', 'label' => 'Laporan Keuangan'],
                        ['route' => 'literasi', 'label' => 'Literasi Finansial'],
                        ['route' => 'pengaturan', 'label' => 'Pengaturan'],
                    ];
                @endphp
                @foreach ($menus as $m)
                    <a href="{{ route($m['route']) }}" wire:navigate
                       class="block px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs($m['route']) ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                        {{ $m['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="p-4 border-t border-slate-100 space-y-2">
                <button type="button" onclick="Livewire.dispatch('open-tx-modal')"
                        class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold transition cursor-pointer">
                    + Catat Transaksi
                </button>
                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full py-2 px-4 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                            Keluar Akun
                        </button>
                    </form>
                @endauth
            </div>
        </aside>

        <!-- Konten Utama -->
        <div class="flex-1 lg:pl-64 flex flex-col min-h-screen pb-20 lg:pb-0">
            <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-slate-200 px-4 sm:px-8 py-3.5 flex items-center justify-between">
                <h2 class="text-base sm:text-lg font-bold text-navy-900">{{ $title ?? 'Dashboard' }}</h2>
                <button type="button" onclick="Livewire.dispatch('open-tx-modal')"
                        class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold cursor-pointer">
                    + Tambah Transaksi
                </button>
            </header>

            <main class="flex-1 px-4 sm:px-8 py-6 max-w-7xl w-full mx-auto space-y-6">
                {{ $slot }}
            </main>
        </div>

        <!-- Bottom Nav Mobile -->
        <nav class="lg:hidden fixed bottom-0 inset-x-0 bg-white border-t border-slate-200 z-30 px-2 py-2 flex justify-around text-[11px]">
            <a href="{{ route('dashboard') }}" wire:navigate class="{{ request()->routeIs('dashboard') ? 'text-emerald-600 font-semibold' : 'text-slate-500' }}">Beranda</a>
            <a href="{{ route('transaksi') }}" wire:navigate class="{{ request()->routeIs('transaksi') ? 'text-emerald-600 font-semibold' : 'text-slate-500' }}">Transaksi</a>
            <a href="{{ route('safe-to-spend') }}" wire:navigate class="{{ request()->routeIs('safe-to-spend') ? 'text-emerald-600 font-semibold' : 'text-slate-500' }}">Safe Spend</a>
            <a href="{{ route('anggaran') }}" wire:navigate class="{{ request()->routeIs('anggaran') ? 'text-emerald-600 font-semibold' : 'text-slate-500' }}">Anggaran</a>
            <a href="{{ route('pengaturan') }}" wire:navigate class="{{ request()->routeIs('pengaturan') ? 'text-emerald-600 font-semibold' : 'text-slate-500' }}">Menu</a>
        </nav>
    </div>

    <!-- Modal Transaksi Global -->
    <livewire:transactions.transaction-form-modal />

    <!-- Toast Notification -->
    <div id="toast-box" class="fixed top-4 right-4 z-50 space-y-2"></div>
    <script>
        window.addEventListener('toast', (e) => {
            const box = document.getElementById('toast-box');
            const el = document.createElement('div');
            el.className = 'px-4 py-3 rounded-xl shadow-lg text-xs sm:text-sm font-medium bg-emerald-600 text-white';
            el.textContent = e.detail?.message || 'Berhasil disimpan!';
            box.appendChild(el);
            setTimeout(() => el.remove(), 3000);
        });
    </script>
    @livewireScripts
</body>
</html>