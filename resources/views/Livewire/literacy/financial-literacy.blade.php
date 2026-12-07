<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap justify-between items-center gap-3">
        <span class="text-xs text-slate-600">Selesai dibaca: <strong>{{ count($prog->read_article_ids ?? []) }}/{{ count($articles) }}</strong> • Skor Kuis: <strong>{{ $prog->quiz_score ?? '-' }}</strong></span>
        <div class="flex gap-2 text-xs font-semibold">
            <button type="button" wire:click="$set('tab', 'artikel')" class="px-3 py-1.5 rounded-lg {{ $tab === 'artikel' ? 'bg-emerald-600 text-white' : 'bg-slate-100' }}">Artikel</button>
            <button type="button" wire:click="$set('tab', 'kuis')" class="px-3 py-1.5 rounded-lg {{ $tab === 'kuis' ? 'bg-emerald-600 text-white' : 'bg-slate-100' }}">Kuis</button>
        </div>
    </div>

    @if ($tab === 'artikel')
        <div class="space-y-4">
            @foreach ($articles as $a)
                <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-2">
                    <h4 class="font-bold text-navy-900">{{ $a['title'] }}</h4>
                    <p class="text-sm text-slate-600">{{ $a['body'] }}</p>
                    <div class="flex justify-between items-center pt-2 text-xs">
                        <span class="text-slate-400">Referensi: {{ $a['ref'] }}</span>
                        <button type="button" wire:click="markRead('{{ $a['id'] }}')" class="text-emerald-600 font-semibold hover:underline">
                            {{ in_array($a['id'], $prog->read_article_ids ?? []) ? '✓ Sudah Dibaca' : 'Tandai Dibaca' }}
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <form wire:submit="submitQuiz" class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4 text-sm">
            <div>
                <p class="font-semibold mb-2">1. Kapan waktu terbaik menyisihkan tabungan?</p>
                <label class="block"><input type="radio" wire:model="quizAnswers.0" value="0"> Di akhir bulan jika tersisa</label>
                <label class="block"><input type="radio" wire:model="quizAnswers.0" value="1"> Di awal saat pemasukan diterima</label>
            </div>
            <div>
                <p class="font-semibold mb-2">2. Apakah transfer antar-akun pribadi menambah total pemasukan?</p>
                <label class="block"><input type="radio" wire:model="quizAnswers.1" value="0"> Ya, dihitung pemasukan baru</label>
                <label class="block"><input type="radio" wire:model="quizAnswers.1" value="1"> Tidak, hanya memindahkan saldo antar-akun</label>
            </div>
            <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-semibold">Periksa Jawaban</button>
        </form>
    @endif
</div>