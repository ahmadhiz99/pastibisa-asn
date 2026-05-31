@extends('layouts.admin')
@section('title', isset($exam) ? 'Edit Paket' : 'Tambah Paket')

@section('content')
<h1 class="text-xl font-bold mb-4">
    {{ isset($exam) ? 'Edit Paket Tryout' : 'Tambah Paket Tryout' }}
</h1>

<form method="POST"
      action="{{ isset($exam) ? route('admin.exams.update', $exam) : route('admin.exams.store') }}"
      class="bg-white rounded-lg shadow p-6 space-y-4 max-w-lg">
    @csrf
    @if(isset($exam)) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium mb-1">Judul Paket</label>
        <input type="text" name="title"
               value="{{ old('title', $exam->title ?? '') }}"
               class="w-full border rounded px-3 py-2 text-sm @error('title') border-red-500 @enderror">
        @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Durasi (menit)</label>
        <input type="number" name="duration_minutes" min="1" max="300"
               value="{{ old('duration_minutes', $exam->duration_minutes ?? 100) }}"
               class="w-full border rounded px-3 py-2 text-sm @error('duration_minutes') border-red-500 @enderror">
        @error('duration_minutes') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="flex items-center gap-2">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" id="is_active"
               {{ old('is_active', $exam->is_active ?? false) ? 'checked' : '' }}>
        <label for="is_active" class="text-sm">Aktifkan paket (tampil di daftar tryout)</label>
    </div>

    <div class="flex gap-3 pt-2">
        <button type="submit"
                class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 text-sm">
            {{ isset($exam) ? 'Perbarui' : 'Simpan' }}
        </button>
        <a href="{{ route('admin.exams.index') }}"
           class="px-6 py-2 rounded border text-sm hover:bg-gray-50">Batal</a>
    </div>
</form>
@endsection