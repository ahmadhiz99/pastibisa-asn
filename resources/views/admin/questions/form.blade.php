@extends('layouts.admin')
@section('title', isset($question) ? 'Edit Soal' : 'Tambah Soal')

@section('content')
<h1 class="text-xl font-bold mb-4">
    {{ isset($question) ? 'Edit Soal' : 'Tambah Soal Baru' }}
</h1>

<form method="POST"
      action="{{ isset($question) ? route('admin.questions.update', $question) : route('admin.questions.store') }}"
      class="bg-white rounded-lg shadow p-6 space-y-4">
    @csrf
    @if(isset($question)) @method('PUT') @endif

    {{-- Kategori --}}
    <div>
        <label class="block text-sm font-medium mb-1">Kategori</label>
        <select name="category" id="category"
                class="w-full border rounded px-3 py-2 text-sm @error('category') border-red-500 @enderror">
            <option value="">-- Pilih Kategori --</option>
            @foreach(['twk' => 'TWK', 'tiu' => 'TIU', 'tkp' => 'TKP'] as $val => $label)
                <option value="{{ $val }}"
                    {{ old('category', $question->category ?? '') === $val ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- Teks Soal --}}
    <div>
        <label class="block text-sm font-medium mb-1">Teks Soal</label>
        <textarea name="question_text" rows="3"
                  class="w-full border rounded px-3 py-2 text-sm @error('question_text') border-red-500 @enderror">{{ old('question_text', $question->question_text ?? '') }}</textarea>
        @error('question_text') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- Opsi Jawaban --}}
    <div>
        <label class="block text-sm font-medium mb-2">Opsi Jawaban</label>
        @foreach(['A','B','C','D','E'] as $opt)
        <div class="flex gap-2 mb-2 items-center">
            <span class="font-bold w-6">{{ $opt }}</span>
            <input type="text" name="options[{{ $opt }}]"
                   value="{{ old('options.'.$opt, isset($question) ? $question->options[$opt] ?? '' : '') }}"
                   class="flex-1 border rounded px-3 py-2 text-sm @error('options.'.$opt) border-red-500 @enderror"
                   placeholder="Opsi {{ $opt }}">
        </div>
        @endforeach
    </div>

    {{-- Jawaban Benar --}}
    <div>
        <label class="block text-sm font-medium mb-1">Jawaban Benar</label>
        <select name="correct_answer"
                class="border rounded px-3 py-2 text-sm @error('correct_answer') border-red-500 @enderror">
            @foreach(['A','B','C','D','E'] as $opt)
                <option value="{{ $opt }}"
                    {{ old('correct_answer', $question->correct_answer ?? '') === $opt ? 'selected' : '' }}>
                    {{ $opt }}
                </option>
            @endforeach
        </select>
        @error('correct_answer') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    {{-- Weights TKP (muncul hanya jika kategori TKP) --}}
    <div id="weights-section" class="{{ old('category', $question->category ?? '') !== 'tkp' ? 'hidden' : '' }}">
        <label class="block text-sm font-medium mb-2">
            Bobot Nilai TKP (skala 1–5 per opsi)
        </label>
        @foreach(['A','B','C','D','E'] as $opt)
        <div class="flex gap-2 mb-2 items-center">
            <span class="font-bold w-6">{{ $opt }}</span>
            <input type="number" name="weights[{{ $opt }}]" min="1" max="5"
                   value="{{ old('weights.'.$opt, isset($question) ? ($question->weights[$opt] ?? '') : '') }}"
                   class="w-24 border rounded px-3 py-2 text-sm"
                   placeholder="1-5">
        </div>
        @endforeach
    </div>

    <div class="flex gap-3 pt-2">
        <button type="submit"
                class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 text-sm">
            {{ isset($question) ? 'Perbarui' : 'Simpan' }}
        </button>
        <a href="{{ route('admin.questions.index') }}"
           class="px-6 py-2 rounded border text-sm hover:bg-gray-50">Batal</a>
    </div>
</form>

<script>
// Toggle weights section berdasarkan kategori
document.getElementById('category').addEventListener('change', function () {
    const ws = document.getElementById('weights-section');
    ws.classList.toggle('hidden', this.value !== 'tkp');
});
</script>
@endsection