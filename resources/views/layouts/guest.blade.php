<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Masuk — AturDuit' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-4 font-sans">
    <div class="w-full max-w-md bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-6">
        <div class="text-center">
            <div class="w-12 h-12 mx-auto rounded-xl bg-gradient-to-br from-emerald-600 to-navy-900 text-white font-bold text-xl flex items-center justify-center">A</div>
            <h1 class="text-xl font-bold text-navy-900 mt-3">AturDuit</h1>
            <p class="text-xs text-slate-500">Kenali Uangmu, Kendalikan Masa Depanmu.</p>
        </div>
        {{ $slot }}
    </div>
    @livewireScripts
</body>
</html>