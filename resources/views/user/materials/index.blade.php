@extends('layouts.app')
@section('title', 'Materi Belajar')

@section('content')
<h1 class="text-xl font-bold mb-4">Materi Belajar</h1>

{{-- Filter Kategori --}}
<div class="flex gap-2 mb-6">
    <a href="{{ route('user.materials.index') }}"
       class="px-4 py-1 rounded-full text-sm border
              {{ !$category ? 'bg-blue-600 text-white border-blue-600' : 'hover:bg-gray-100' }}">
        Semua
    </a>
    @foreach(['twk' => 'TWK', 'tiu' => 'TIU', 'tkp' => 'TKP'] as $val => $label)
    <a href="{{ route('user.materials.index', ['category' => $val]) }}"
       class="px-4 py-1 rounded-full text-sm border
              {{ $category === $val ? 'bg-blue-600 text-white border-blue-600' : 'hover:bg-gray-100' }}">
        {{ $label }}
    </a>
    @endforeach
</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($materials as $material)
    <a href="{{ route('user.materials.show', $material) }}"
       class="bg-white rounded-lg shadow p-5 hover:shadow-md transition">
        <span class="uppercase text-xs font-bold px-2 py-1 rounded mb-3 inline-block
            {{ $material->category === 'twk' ? 'bg-blue-100 text-blue-700' : '' }}
            {{ $material->category === 'tiu' ? 'bg-green-100 text-green-700' : '' }}
            {{ $material->category === 'tkp' ? 'bg-purple-100 text-purple-700' : '' }}">
            {{ $material->category }}
        </span>
        <h2 class="font-semibold mt-1">{{ $material->title }}</h2>
    </a>
    @empty
    <div class="col-span-3 text-center py-10 text-gray-400">
        Belum ada materi tersedia.
    </div>
    @endforelse
</div>

<div class="mt-4">{{ $materials->links() }}</div>
@endsection