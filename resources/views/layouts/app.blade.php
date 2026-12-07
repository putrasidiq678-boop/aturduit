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
                        ['route' => 'dashboard', 'label' => 'Dashboard', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>'],
                        ['route' => 'transaksi', 'label' => 'Transaksi', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/>'],
                        ['route' => 'anggaran', 'label' => 'Anggaran', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/>'],
                        ['route' => 'safe-to-spend', 'label' => 'Safe-to-Spend', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7zm13 5h5"/>'],
                        ['route' => 'tabungan', 'label' => 'Tujuan Tabungan', 'icon' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>'],
                        ['route' => 'utang', 'label' => 'Utang & Tagihan', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5l-3-2-3 2-3-2-3 2V5a2 2 0 012-2h10a2 2 0 012 2v16z"/>'],
                        ['route' => 'laporan', 'label' => 'Laporan Keuangan', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6m6 0h6m-6 0V9a2 2 0 012-2h2a2 2 0 012 2v10m0 0h4a2 2 0 002-2v-4a2 2 0 00-2-2h-4"/>'],
                        ['route' => 'literasi', 'label' => 'Literasi Finansial', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>'],
                        ['route' => 'pengaturan', 'label' => 'Pengaturan', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><circle cx="12" cy="12" r="3"/>'],
                    ];
                @endphp
                @foreach ($menus as $m)
                    <a href="{{ route($m['route']) }}" wire:navigate
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs($m['route']) ? 'bg-emerald-50 text-emerald-700 font-semibold' : 'text-slate-600 hover:bg-slate-100' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">{!! $m['icon'] !!}</svg>
                        <span>{{ $m['label'] }}</span>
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
            <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-slate-200 px-4 sm:px-8 py-3.5 flex items-center justify-between gap-3">
                <h2 class="text-base sm:text-lg font-bold text-navy-900 truncate">{{ $title ?? 'Dashboard' }}</h2>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" onclick="Livewire.dispatch('open-onboarding-modal')"
                            class="hidden sm:inline-flex items-center px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-navy-800 text-xs font-semibold cursor-pointer">
                        Panduan Awal
                    </button>
                    <button type="button" onclick="Livewire.dispatch('open-tx-modal')"
                            class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold cursor-pointer">
                        + Tambah Transaksi
                    </button>
                </div>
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

    <!-- Modal Global -->
    <livewire:transactions.transaction-form-modal />
    <livewire:onboarding.onboarding-modal />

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