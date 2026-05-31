<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Question;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::withCount('questions')->latest()->paginate(10);
        return view('admin.exams.index', compact('exams'));
    }

    public function create()
    {
        return view('admin.exams.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:300'],
            'is_active'        => ['boolean'],
        ]);

        Exam::create($data);

        return redirect()->route('admin.exams.index')
                         ->with('success', 'Paket tryout berhasil dibuat.');
    }

    public function edit(Exam $exam)
    {
        return view('admin.exams.form', compact('exam'));
    }

    public function update(Request $request, Exam $exam)
    {
        $data = $request->validate([
            'title'            => ['required', 'string', 'max:255'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:300'],
            'is_active'        => ['boolean'],
        ]);

        $exam->update($data);

        return redirect()->route('admin.exams.index')
                         ->with('success', 'Paket tryout diperbarui.');
    }

    public function destroy(Exam $exam)
    {
        $exam->delete();
        return redirect()->route('admin.exams.index')
                         ->with('success', 'Paket tryout dihapus.');
    }

    public function editQuestions(Exam $exam)
    {
        $exam->load('questions');
        $questions = Question::orderBy('category')->get()->groupBy('category');
        return view('admin.exams.questions', compact('exam', 'questions'));
    }

    public function syncQuestions(Request $request, Exam $exam)
    {
        $request->validate([
            'question_ids'   => ['required', 'array'],
            'question_ids.*' => ['integer', 'exists:questions,id'],
        ]);

        // sync() otomatis: tambah baru, hapus yang dihilangkan, skip duplikat
        $syncData = collect($request->question_ids)
            ->mapWithKeys(fn($id, $index) => [$id => ['order' => $index + 1]])
            ->toArray();

        $exam->questions()->sync($syncData);

        return redirect()->route('admin.exams.index')
                         ->with('success', 'Komposisi soal disimpan.');
    }
}