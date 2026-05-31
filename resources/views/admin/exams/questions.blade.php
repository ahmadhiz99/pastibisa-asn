@extends('layouts.admin')
@section('title', 'Atur Soal Paket')

@section('content')
<h1 class="text-xl font-bold mb-2">Atur Soal: {{ $exam->title }}</h1>
<p class="text-sm text-gray-500 mb-6">Centang soal yang ingin dimasukkan ke paket ini.</p>

<form method="POST" action="{{ route('admin.exams.questions.sync', $exam) }}">
    @csrf @method('PUT')

    @foreach($questions as $category => $categoryQuestions)
    <div class="bg-white rounded-lg shadow mb-4 overflow-hidden">
        <div class="px-4 py-3 bg-gray-50 font-bold uppercase text-sm">{{ $category }}</div>
        @foreach($categoryQuestions as $q)
        <label class="flex items-start gap-3 px-4 py-3 border-t hover:bg-gray-50 cursor-pointer">
            <input type="checkbox" name="question_ids[]" value="{{ $q->id }}"
                   class="mt-0.5"
                   {{ $exam->questions->contains($q->id) ? 'checked' : '' }}>
            <span class="text-sm">{{ $q->question_text }}</span>
        </label>
        @endforeach
    </div>
    @endforeach

    <button type="submit"
            class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 text-sm">
        Simpan Komposisi Soal
    </button>
</form>
@endsection