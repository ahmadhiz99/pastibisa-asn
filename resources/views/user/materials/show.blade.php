@extends('layouts.app')
@section('title', $material->title)

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('user.materials.index') }}"
       class="text-sm text-blue-600 hover:underline mb-4 inline-block">
        ← Kembali ke Daftar Materi
    </a>

    <div class="bg-white rounded-lg shadow p-8">
        <span class="uppercase text-xs font-bold px-2 py-1 rounded inline-block mb-3
            {{ $material->category === 'twk' ? 'bg-blue-100 text-blue-700' : '' }}
            {{ $material->category === 'tiu' ? 'bg-green-100 text-green-700' : '' }}
            {{ $material->category === 'tkp' ? 'bg-purple-100 text-purple-700' : '' }}">
            {{ $material->category }}
        </span>
        <h1 class="text-2xl font-bold mb-6">{{ $material->title }}</h1>
        <div class="prose max-w-none">
            {!! $material->content !!}
        </div>
    </div>
</div>
@endsection