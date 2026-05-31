@extends('layouts.app')
@section('title', 'Tryout Resmi')

@section('content')
<h1 class="text-xl font-bold mb-6">Paket Tryout Resmi</h1>

@forelse($exams as $exam)
<div class="bg-white rounded-lg shadow p-6 mb-4 flex justify-between items-center">
    <div>
        <h2 class="font-bold text-lg">{{ $exam->title }}</h2>
        <p class="text-sm text-gray-500 mt-1">
            ⏱ {{ $exam->duration_minutes }} menit &nbsp;|&nbsp;
            📝 {{ $exam->questions_count }} soal
        </p>
    </div>
    <form method="POST" action="{{ route('user.exam.tryout.start', $exam) }}">
        @csrf
        <button type="submit"
                class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 text-sm font-medium">
            Mulai Tryout
        </button>
    </form>
</div>
@empty
<div class="bg-white rounded-lg shadow p-10 text-center text-gray-400">
    Belum ada paket tryout yang tersedia.
</div>
@endforelse
@endsection