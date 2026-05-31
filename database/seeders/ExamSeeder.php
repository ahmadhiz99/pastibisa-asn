<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\Question;
use Illuminate\Database\Seeder;

class ExamSeeder extends Seeder
{
    public function run(): void
    {
        $exam = Exam::create([
            'title'            => 'Tryout CAT CPNS Sesi 1',
            'duration_minutes' => 100,
            'is_active'        => true,
        ]);

        // Ambil semua soal yang sudah di-seed, assign ke paket tryout
        $questions = Question::orderBy('category')->get();

        $syncData = $questions->mapWithKeys(
            fn($q, $index) => [$q->id => ['order' => $index + 1]]
        )->toArray();

        $exam->questions()->sync($syncData);
    }
}