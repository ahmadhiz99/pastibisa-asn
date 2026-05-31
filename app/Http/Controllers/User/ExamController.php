<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamSession;
use App\Services\ExamSessionService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExamController extends Controller
{
    public function __construct(private ExamSessionService $sessionService) {}

    public function tryoutIndex()
    {
        $exams = Exam::active()->withCount('questions')->get();
        return view('user.exams.tryout-list', compact('exams'));
    }

    public function startTryout(Request $request, Exam $exam)
    {
        // Cegah dobel sesi aktif
        $activeSession = ExamSession::where('user_id', auth()->id())
                                    ->whereNull('ended_at')
                                    ->first();

        if ($activeSession) {
            return redirect()->route('user.exam.session', $activeSession)
                             ->with('warning', 'Selesaikan sesi yang sedang berjalan dulu.');
        }

        $session = $this->sessionService->startTryout($exam->id, auth()->id());

        return redirect()->route('user.exam.session', $session);
    }

    public function mandiriForm()
    {
        return view('user.exams.mandiri-form');
    }

    public function startMandiri(Request $request)
    {
        $request->validate([
            'categories'       => ['required', 'array', 'min:1'],
            'categories.*'     => [Rule::in(['twk', 'tiu', 'tkp'])],
            'total_questions'  => ['required', 'integer', 'min:5', 'max:200'],
            'duration_minutes' => ['nullable', 'integer', 'min:5', 'max:300'],
        ]);

        $session = $this->sessionService->startMandiri(
            categories:      $request->categories,
            totalQuestions:  (int) $request->total_questions,
            durationMinutes: $request->duration_minutes
                                ? (int) $request->duration_minutes
                                : null,
            userId:          auth()->id()
        );

        return redirect()->route('user.exam.session', $session);
    }

    public function session(ExamSession $session)
    {
        abort_if($session->user_id !== auth()->id(), 403);

        if (!$session->isActive()) {
            return redirect()->route('user.exam.result', $session);
        }

        // Validasi timer server-side setiap halaman dimuat
        if ($session->isTimeUp()) {
            $this->sessionService->autoSubmit($session);
            return redirect()->route('user.exam.result', $session)
                             ->with('info', 'Waktu habis. Ujian disubmit otomatis.');
        }

        $questions   = $session->getQuestions();
        $userAnswers = $session->userAnswers()
                               ->pluck('chosen_option', 'question_id')
                               ->toArray();
        $flaggedIds  = $session->userAnswers()
                               ->where('is_flagged', true)
                               ->pluck('question_id')
                               ->toArray();

        return view('user.exams.session', compact(
            'session', 'questions', 'userAnswers', 'flaggedIds'
        ));
    }

    public function saveAnswer(Request $request, ExamSession $session)
    {
        abort_if($session->user_id !== auth()->id(), 403);
        abort_if(!$session->isActive(), 409, 'Sesi sudah berakhir.');

        $request->validate([
            'question_id'   => ['required', 'integer', 'exists:questions,id'],
            'chosen_option' => ['nullable', Rule::in(['A','B','C','D','E'])],
            'is_flagged'    => ['nullable', 'boolean'],
        ]);

        $result = $this->sessionService->saveAnswer(
            session:      $session,
            questionId:   $request->question_id,
            chosenOption: $request->chosen_option,
            isFlagged:    $request->has('is_flagged')
                            ? $request->boolean('is_flagged')
                            : null
        );

        return response()->json($result);
    }

    public function submit(Request $request, ExamSession $session)
    {
        abort_if($session->user_id !== auth()->id(), 403);
        abort_if(!$session->isActive(), 409);

        $this->sessionService->submit($session);

        return redirect()->route('user.exam.result', $session)
                         ->with('success', 'Ujian berhasil disubmit!');
    }

    public function result(ExamSession $session)
    {
        abort_if($session->user_id !== auth()->id(), 403);

        $session->load(['examResult', 'userAnswers.question', 'exam']);

        return view('user.exams.result', compact('session'));
    }

    public function history()
    {
        $sessions = ExamSession::where('user_id', auth()->id())
                               ->with('examResult', 'exam')
                               ->completed()
                               ->latest('ended_at')
                               ->paginate(10);

        return view('user.exams.history', compact('sessions'));
    }
}