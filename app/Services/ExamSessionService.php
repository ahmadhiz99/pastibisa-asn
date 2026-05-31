<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\ExamSession;
use App\Models\Question;
use App\Models\UserAnswer;
use App\Models\ExamResult;
use Illuminate\Support\Facades\DB;

class ExamSessionService
{
    public function __construct(private ScoringService $scoringService) {}

    // ── A. START TRYOUT RESMI ─────────────────────────────────────────────────

    public function startTryout(int $examId, int $userId): ExamSession
    {
        $exam = Exam::active()->findOrFail($examId);

        return DB::transaction(function () use ($exam, $userId) {
            $session = ExamSession::create([
                'user_id'      => $userId,
                'exam_id'      => $exam->id,
                'session_type' => 'tryout',
                'started_at'   => now(),
            ]);

            $this->seedEmptyAnswers($session, $exam->questions->pluck('id'));

            return $session;
        });
    }

    // ── B. START LATIHAN MANDIRI ──────────────────────────────────────────────

    public function startMandiri(
        array $categories,
        int   $totalQuestions,
        ?int  $durationMinutes,
        int   $userId
    ): ExamSession {
        // Random sampling — ID dikunci agar konsisten saat refresh
        $questionIds = Question::whereIn('category', $categories)
            ->inRandomOrder()
            ->take($totalQuestions)
            ->pluck('id')
            ->toArray();

        return DB::transaction(function () use ($questionIds, $durationMinutes, $userId) {
            $session = ExamSession::create([
                'user_id'         => $userId,
                'exam_id'         => null,
                'session_type'    => 'mandiri',
                'started_at'      => now(),
                'custom_settings' => [
                    'duration_minutes' => $durationMinutes,
                    'question_ids'     => $questionIds,
                ],
            ]);

            $this->seedEmptyAnswers($session, $questionIds);

            return $session;
        });
    }

    // ── SIMPAN JAWABAN (dengan validasi timer server-side) ────────────────────

    public function saveAnswer(
        ExamSession $session,
        int         $questionId,
        ?string     $chosenOption,
        ?bool       $isFlagged = null
    ): array {
        // Cek waktu di server setiap request masuk
        if ($session->isTimeUp()) {
            $this->autoSubmit($session);
            return ['time_up' => true, 'remaining' => 0];
        }

        $data = ['chosen_option' => $chosenOption];

        if ($isFlagged !== null) {
            $data['is_flagged'] = $isFlagged;
        }

        UserAnswer::where('session_id', $session->id)
                  ->where('question_id', $questionId)
                  ->update($data);

        return [
            'time_up'   => false,
            'remaining' => $session->getRemainingSeconds(),
        ];
    }

    // ── SUBMIT MANUAL ─────────────────────────────────────────────────────────

    public function submit(ExamSession $session): ExamResult
    {
        return $this->scoringService->calculate($session);
    }

    // ── AUTO-SUBMIT (waktu habis) ─────────────────────────────────────────────

    public function autoSubmit(ExamSession $session): ExamResult
    {
        $session->refresh();

        if (!$session->isActive()) {
            return $session->examResult()->first();
        }

        return $this->scoringService->calculate($session);
    }

    // ── HELPER: buat baris UserAnswer kosong saat sesi dimulai ───────────────

    private function seedEmptyAnswers(ExamSession $session, iterable $questionIds): void
    {
        $now  = now();
        $rows = collect($questionIds)->map(fn($qid) => [
            'session_id'    => $session->id,
            'question_id'   => $qid,
            'chosen_option' => null,
            'is_flagged'    => false,
            'score'         => null,
            'created_at'    => $now,
            'updated_at'    => $now,
        ])->toArray();

        UserAnswer::insert($rows);
    }
}