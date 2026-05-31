@extends('layouts.admin')
@section('title', isset($material) ? 'Edit Materi' : 'Tambah Materi')

@section('content')
<h1 class="text-xl font-bold mb-4">
    {{ isset($material) ? 'Edit Materi' : 'Tambah Materi Baru' }}
</h1>

<form method="POST"
      action="{{ isset($material) ? route('admin.materials.update', $material) : route('admin.materials.store') }}"
      class="bg-white rounded-lg shadow p-6 space-y-4">
    @csrf
    @if(isset($material)) @method('PUT') @endif

    <div>
        <label class="block text-sm font-medium mb-1">Kategori</label>
        <select name="category"
                class="w-full border rounded px-3 py-2 text-sm @error('category') border-red-500 @enderror">
            @foreach(['twk' => 'TWK', 'tiu' => 'TIU', 'tkp' => 'TKP'] as $val => $label)
            <option value="{{ $val }}"
                {{ old('category', $material->category ?? '') === $val ? 'selected' : '' }}>
                {{ $label }}
            </option>
            @endforeach
        </select>
        @error('category') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Judul</label>
        <input type="text" name="title"
               value="{{ old('title', $material->title ?? '') }}"
               class="w-full border rounded px-3 py-2 text-sm @error('title') border-red-500 @enderror">
        @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1">Konten (HTML diperbolehkan)</label>
        <textarea name="content" rows="12"
                  class="w-full border rounded px-3 py-2 text-sm font-mono @error('content') border-red-500 @enderror">{{ old('content', $material->content ?? '') }}</textarea>
        @error('content') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3 pt-2">
        <button type="submit"
                class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 text-sm">
            {{ isset($material) ? 'Perbarui' : 'Simpan' }}
        </button>
        <a href="{{ route('admin.materials.index') }}"
           class="px-6 py-2 rounded border text-sm hover:bg-gray-50">Batal</a>
    </div>
</form>
@endsection