<?php

namespace App\Services;

use App\Models\ExamSession;
use App\Models\ExamResult;
use Illuminate\Support\Facades\DB;

class ScoringService
{
    /**
     * Kalkulasi skor dan simpan ke exam_results.
     * Dipanggil saat manual submit ATAU auto-submit (time-up).
     */
    public function calculate(int|ExamSession $session): ExamResult
    {
        if (is_int($session)) {
            $session = ExamSession::with('userAnswers.question')->findOrFail($session);
        } else {
            $session->loadMissing('userAnswers.question');
        }

        $twkScore = 0;
        $tiuScore = 0;
        $tkpScore = 0;

        $correctCount = 0;
        $wrongCount   = 0;
        $emptyCount   = 0;

        DB::transaction(function () use (
            $session, &$twkScore, &$tiuScore, &$tkpScore,
            &$correctCount, &$wrongCount, &$emptyCount
        ) {
            foreach ($session->userAnswers as $answer) {
                $question = $answer->question;

                // Hitung skor per jawaban menggunakan method di Model
                $score = $question->getScoreForOption($answer->chosen_option);

                // Simpan skor ke baris user_answers
                $answer->update(['score' => $score]);

                // Akumulasi per subtes
                match ($question->category) {
                    'twk' => $twkScore += $score,
                    'tiu' => $tiuScore += $score,
                    'tkp' => $tkpScore += $score,
                };

                // Statistik jawaban
                if ($answer->chosen_option === null) {
                    $emptyCount++;
                } elseif ($question->category !== 'tkp' && $score === 0) {
                    $wrongCount++;
                } else {
                    $correctCount++;
                }
            }

            // Tandai sesi selesai
            $session->update(['ended_at' => now()]);

            // Simpan rekap nilai
            ExamResult::updateOrCreate(
                ['session_id' => $session->id],
                [
                    'user_id'       => $session->user_id,
                    'twk_score'     => $twkScore,
                    'tiu_score'     => $tiuScore,
                    'tkp_score'     => $tkpScore,
                    'total_score'   => $twkScore + $tiuScore + $tkpScore,
                    'correct_count' => $correctCount,
                    'wrong_count'   => $wrongCount,
                    'empty_count'   => $emptyCount,
                ]
            );
        });

        return $session->examResult()->first();
    }
}