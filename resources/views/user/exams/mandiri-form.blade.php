@extends('layouts.app')
@section('title', 'Latihan Mandiri')

@section('content')
<h1 class="text-xl font-bold mb-4">Atur Latihan Mandiri</h1>

<form method="POST" action="{{ route('user.exam.mandiri.start') }}"
      class="bg-white rounded-lg shadow p-6 space-y-4 max-w-lg">
    @csrf

    <div>
        <label class="block text-sm font-medium mb-2">Kategori Soal</label>
        @foreach(['twk' => 'TWK — Tes Wawasan Kebangsaan',
                  'tiu' => 'TIU — Tes Intelegensia Umum',
                  'tkp' => 'TKP — Tes Karakteristik Pribadi'] as $val => $label)
        <label class="flex items-center gap-2 mb-2 cursor-pointer">
            <input type="checkbox" name="categories[]" value="{{ $val }}"
                   {{ in_array($val, old('categories', ['twk','tiu','tkp'])) ? 'checked' : '' }}>
            <span class="text-sm">{{ $label }}</span>
        </label>
        @endforeach
        @error('categories') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Jumlah Soal</label>
        <input type="number" name="total_questions" min="5" max="200"
               value="{{ old('total_questions', 30) }}"
               class="w-full border rounded px-3 py-2 text-sm">
        @error('total_questions') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">
            Durasi (menit) — <span class="text-gray-400 font-normal">kosongkan untuk mode santai</span>
        </label>
        <input type="number" name="duration_minutes" min="5" max="300"
               value="{{ old('duration_minutes') }}"
               placeholder="Contoh: 90"
               class="w-full border rounded px-3 py-2 text-sm">
    </div>

    <button type="submit"
            class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700 text-sm font-medium">
        Mulai Latihan
    </button>
</form>
@endsection