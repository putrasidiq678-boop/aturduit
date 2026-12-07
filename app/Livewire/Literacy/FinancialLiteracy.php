<?php

namespace App\Livewire\Literacy;

use App\Models\{LiteracyArticle, LiteracyProgress, User};
use Livewire\Attributes\{Layout, Title};
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Literasi Finansial — AturDuit')]
class FinancialLiteracy extends Component
{
    public string $tab = 'artikel';
    public array $quizAnswers = [];

    // Form Admin CRUD Artikel
    public ?int $editingId = null;
    public string $category = 'Dasar Pengelolaan Keuangan';
    public string $title = '';
    public string $body = '';
    public string $reference = '';

    public function mount(): void
    {
        if (LiteracyArticle::count() === 0) {
            LiteracyArticle::insert([
                ['category' => 'Dasar Pengelolaan Keuangan', 'title' => 'Memahami Cash Flow & Kebutuhan vs Keinginan', 'body' => 'Kelompokkan pengeluaran ke Kebutuhan pokok (makan, kos, kuota) dan Keinginan (nongkrong, hiburan). Sisihkan tabungan di awal saat uang saku masuk.', 'reference' => 'OJK — Sikapi Uangmu', 'created_at' => now(), 'updated_at' => now()],
                ['category' => 'Dana Darurat', 'title' => 'Cara Menghitung Dana Darurat Mahasiswa', 'body' => 'Dana darurat adalah dana likuid khusus kejadian tak terduga. Mahasiswa dapat menargetkan Rp500.000–Rp1.500.000 sebagai langkah awal.', 'reference' => 'OJK — Perencanaan Dana Darurat', 'created_at' => now(), 'updated_at' => now()],
                ['category' => 'Utang', 'title' => 'Risiko Paylater & Utang Konsumtif', 'body' => 'Paylater memiliki biaya layanan dan denda keterlambatan yang memotong Safe-to-Spend bulan berikutnya. Hindari cicilan untuk barang konsumtif.', 'reference' => 'OJK — Waspada Paylater', 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }

    public function saveArticle(): void
    {
        $user = auth()->user() ?? User::firstOrFail();
        abort_unless($user->is_admin, 403);

        $data = $this->validate([
            'category'  => 'required|string|max:100',
            'title'     => 'required|string|max:180',
            'body'      => 'required|string',
            'reference' => 'nullable|string|max:180',
        ]);

        $this->editingId
            ? LiteracyArticle::where('id', $this->editingId)->update($data)
            : LiteracyArticle::create($data);

        $this->reset(['editingId', 'title', 'body', 'reference']);
        $this->dispatch('toast', message: 'Artikel berhasil disimpan!');
    }

    public function editArticle(int $id): void
    {
        $art = LiteracyArticle::findOrFail($id);
        $this->editingId = $art->id;
        $this->category = $art->category;
        $this->title = $art->title;
        $this->body = $art->body;
        $this->reference = $art->reference ?? '';
    }

    public function deleteArticle(int $id): void
    {
        $user = auth()->user() ?? User::firstOrFail();
        abort_unless($user->is_admin, 403);
        LiteracyArticle::where('id', $id)->delete();
        $this->dispatch('toast', message: 'Artikel dihapus.');
    }

    public function markRead(int $id): void
    {
        $user = auth()->user() ?? User::firstOrFail();
        $prog = LiteracyProgress::firstOrCreate(['user_id' => $user->id], ['read_article_ids' => []]);
        $ids = $prog->read_article_ids ?? [];
        if (!in_array($id, $ids)) {
            $ids[] = $id;
            $prog->update(['read_article_ids' => $ids]);
        }
        $this->dispatch('toast', message: 'Artikel ditandai selesai dibaca!');
    }

    public function submitQuiz(): void
    {
        $correct = [0 => 1, 1 => 1];
        $score = 0;
        foreach ($correct as $idx => $ans) {
            if ((int) ($this->quizAnswers[$idx] ?? -1) === $ans) $score += 50;
        }
        $user = auth()->user() ?? User::firstOrFail();
        LiteracyProgress::updateOrCreate(['user_id' => $user->id], ['quiz_score' => $score, 'quiz_answers' => $this->quizAnswers]);
        $this->dispatch('toast', message: "Skor kuis kamu: {$score}/100");
    }

    public function render()
    {
        $user = auth()->user() ?? User::firstOrFail();
        $prog = LiteracyProgress::firstOrCreate(['user_id' => $user->id], ['read_article_ids' => []]);
        $articles = LiteracyArticle::latest()->get();

        return view('livewire.literacy.financial-literacy', compact('articles', 'prog', 'user'));
    }
}