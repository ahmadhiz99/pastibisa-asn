<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuestionController extends Controller
{
    public function index()
    {
        $questions = Question::latest()->paginate(20);
        return view('admin.questions.index', compact('questions'));
    }

    public function create()
    {
        return view('admin.questions.form');
    }

    public function store(Request $request)
    {
        $data = $this->validateQuestion($request);
        Question::create($data);

        return redirect()->route('admin.questions.index')
                         ->with('success', 'Soal berhasil ditambahkan.');
    }

    public function edit(Question $question)
    {
        return view('admin.questions.form', compact('question'));
    }

    public function update(Request $request, Question $question)
    {
        $data = $this->validateQuestion($request);
        $question->update($data);

        return redirect()->route('admin.questions.index')
                         ->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroy(Question $question)
    {
        $question->delete();
        return redirect()->route('admin.questions.index')
                         ->with('success', 'Soal dihapus.');
    }

    private function validateQuestion(Request $request): array
    {
        $rules = [
            'category'       => ['required', Rule::in(['twk', 'tiu', 'tkp'])],
            'question_text'  => ['required', 'string'],
            'options'        => ['required', 'array'],
            'options.A'      => ['required', 'string'],
            'options.B'      => ['required', 'string'],
            'options.C'      => ['required', 'string'],
            'options.D'      => ['required', 'string'],
            'options.E'      => ['required', 'string'],
            'correct_answer' => ['required', Rule::in(['A','B','C','D','E'])],
        ];

        // Weights wajib diisi jika kategori TKP
        if ($request->input('category') === 'tkp') {
            $rules['weights']   = ['required', 'array'];
            $rules['weights.A'] = ['required', 'integer', 'min:1', 'max:5'];
            $rules['weights.B'] = ['required', 'integer', 'min:1', 'max:5'];
            $rules['weights.C'] = ['required', 'integer', 'min:1', 'max:5'];
            $rules['weights.D'] = ['required', 'integer', 'min:1', 'max:5'];
            $rules['weights.E'] = ['required', 'integer', 'min:1', 'max:5'];
        } else {
            $rules['weights'] = ['nullable'];
        }

        return $request->validate($rules);
    }
}