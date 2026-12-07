<?php

namespace App\Livewire\Literacy;

use App\Models\{LiteracyProgress, User};
use Livewire\Attributes\{Layout, Title};
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Literasi Finansial — AturDuit')]
class FinancialLiteracy extends Component
{
    public string $tab = 'artikel';
    public array $quizAnswers = [];

    public function markRead(string $id): void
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
        LiteracyProgress::updateOrCreate(
            ['user_id' => $user->id],
            ['quiz_score' => $score, 'quiz_answers' => $this->quizAnswers]
        );
        $this->dispatch('toast', message: "Skor kuis kamu: {$score}/100");
    }

    public function render()
    {
        $user = auth()->user() ?? User::firstOrFail();
        $prog = LiteracyProgress::firstOrCreate(['user_id' => $user->id], ['read_article_ids' => []]);
        $articles = [
            ['id' => 'a1', 'title' => 'Memahami Cash Flow & Kebutuhan vs Keinginan', 'body' => 'Kelompokkan pengeluaran ke Kebutuhan pokok (makan, kos, kuota) dan Keinginan (nongkrong, hiburan). Sisihkan tabungan di awal saat uang saku masuk.', 'ref' => 'OJK — Sikapi Uangmu'],
            ['id' => 'a2', 'title' => 'Cara Menghitung Dana Darurat Mahasiswa', 'body' => 'Dana darurat adalah dana likuid khusus kejadian tak terduga. Mahasiswa dapat menargetkan Rp500.000–Rp1.500.000 sebagai langkah awal.', 'ref' => 'OJK — Perencanaan Dana Darurat'],
            ['id' => 'a3', 'title' => 'Risiko Paylater & Utang Konsumtif', 'body' => 'Paylater memiliki biaya layanan dan denda keterlambatan yang memotong Safe-to-Spend bulan berikutnya. Hindari cicilan untuk barang konsumtif.', 'ref' => 'OJK — Waspada Paylater'],
        ];
        return view('livewire.literacy.financial-literacy', compact('articles', 'prog'));
    }
}