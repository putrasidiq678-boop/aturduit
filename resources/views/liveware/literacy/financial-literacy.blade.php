<div class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap justify-between items-center gap-3">
        <span class="text-xs text-slate-600">Selesai dibaca: <strong>{{ count($prog->read_article_ids ?? []) }}/{{ $articles->count() }}</strong> • Skor Kuis: <strong>{{ $prog->quiz_score ?? '-' }}</strong></span>
        <div class="flex gap-2 text-xs font-semibold">
            <button type="button" wire:click="$set('tab', 'artikel')" class="px-3 py-1.5 rounded-lg {{ $tab === 'artikel' ? 'bg-emerald-600 text-white' : 'bg-slate-100' }}">Artikel</button>
            <button type="button" wire:click="$set('tab', 'kuis')" class="px-3 py-1.5 rounded-lg {{ $tab === 'kuis' ? 'bg-emerald-600 text-white' : 'bg-slate-100' }}">Kuis</button>
        </div>
    </div>

    @if ($tab === 'artikel')
        @if ($user->is_admin)
            <div class="bg-white rounded-2xl border border-emerald-200 p-5 space-y-3">
                <h4 class="font-bold text-sm text-navy-900">{{ $editingId ? 'Edit Artikel (Admin)' : 'Tambah Artikel Edukasi (Admin)' }}</h4>
                <form wire:submit="saveArticle" class="space-y-3 text-sm">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <input type="text" wire:model="category" placeholder="Kategori (mis: Tabungan)" class="px-3 py-2 rounded-xl border border-slate-300" />
                        <input type="text" wire:model="reference" placeholder="Referensi (mis: OJK)" class="px-3 py-2 rounded-xl border border-slate-300" />
                    </div>
                    <input type="text" wire:model="title" placeholder="Judul Artikel" class="w-full px-3 py-2 rounded-xl border border-slate-300" />
                    <textarea wire:model="body" rows="3" placeholder="Isi materi edukasi..." class="w-full px-3 py-2 rounded-xl border border-slate-300"></textarea>
                    <div class="flex gap-2">
                        <button type="submit" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-semibold">{{ $editingId ? 'Perbarui Artikel' : 'Simpan Artikel' }}</button>
                        @if ($editingId)
                            <button type="button" wire:click="$reset(['editingId', 'title', 'body', 'reference'])" class="px-4 py-2 rounded-xl bg-slate-100 text-xs font-semibold">Batal</button>
                        @endif
                    </div>
                </form>
            </div>
        @endif

        <div class="space-y-4">
            @foreach ($articles as $a)
                <div wire:key="art-{{ $a->id }}" class="bg-white rounded-2xl border border-slate-200 p-5 space-y-2">
                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700">{{ $a->category }}</span>
                    <h4 class="font-bold text-navy-900">{{ $a->title }}</h4>
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $a->body }}</p>
                    <div class="flex flex-wrap justify-between items-center gap-2 pt-2 text-xs">
                        <span class="text-slate-400">Referensi: {{ $a->reference ?: '-' }}</span>
                        <div class="flex items-center gap-3">
                            @if ($user->is_admin)
                                <button type="button" wire:click="editArticle({{ $a->id }})" class="text-navy-800 font-semibold hover:underline">Edit</button>
                                <button type="button" wire:click="deleteArticle({{ $a->id }})" wire:confirm="Hapus artikel ini?" class="text-rose-600 font-semibold hover:underline">Hapus</button>
                            @endif
                            <button type="button" wire:click="markRead({{ $a->id }})" class="text-emerald-600 font-semibold hover:underline">
                                {{ in_array($a->id, $prog->read_article_ids ?? []) ? '✓ Sudah Dibaca' : 'Tandai Dibaca' }}
                            </button>
                        </div>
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