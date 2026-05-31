@extends('layouts.app')
@section('title', 'Hasil Ujian')

@section('content')
<h1 class="text-xl font-bold mb-6">Hasil Ujian</h1>

@php $result = $session->examResult @endphp

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-blue-600 text-white rounded-lg p-4 text-center">
        <div class="text-3xl font-bold">{{ $result->total_score }}</div>
        <div class="text-sm opacity-80">Total Skor</div>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
        <div class="text-2xl font-bold text-blue-700">{{ $result->twk_score }}</div>
        <div class="text-sm text-gray-500">TWK</div>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
        <div class="text-2xl font-bold text-green-700">{{ $result->tiu_score }}</div>
        <div class="text-sm text-gray-500">TIU</div>
    </div>
    <div class="bg-white rounded-lg shadow p-4 text-center">
        <div class="text-2xl font-bold text-purple-700">{{ $result->tkp_score }}</div>
        <div class="text-sm text-gray-500">TKP</div>
    </div>
</div>

<div class="bg-white rounded-lg shadow p-4 mb-6 flex gap-6 text-sm">
    <span class="text-green-600 font-medium">✓ Benar: {{ $result->correct_count }}</span>
    <span class="text-red-500 font-medium">✗ Salah: {{ $result->wrong_count }}</span>
    <span class="text-gray-400 font-medium">— Kosong: {{ $result->empty_count }}</span>
</div>

{{-- Pembahasan per soal --}}
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="font-bold mb-4">Pembahasan</h2>
    <div class="space-y-4">
        @foreach($session->userAnswers as $i => $answer)
        <div class="border rounded p-4
                    {{ $answer->score > 0 ? 'border-green-300 bg-green-50' : 'border-red-200 bg-red-50' }}">
            <p class="text-xs text-gray-400 mb-1">
                Soal {{ $i + 1 }} — <span class="uppercase font-bold">{{ $answer->question->category }}</span>
                — Skor: <strong>{{ $answer->score }}</strong>
            </p>
            <p class="text-sm font-medium mb-2">{{ $answer->question->question_text }}</p>
            <p class="text-xs">
                Jawaban kamu: <strong>{{ $answer->chosen_option ?? '(tidak dijawab)' }}</strong> |
                Jawaban benar: <strong class="text-green-700">{{ $answer->question->correct_answer }}</strong>
            </p>
        </div>
        @endforeach
    </div>
</div>

<div class="mt-4 flex gap-3">
    <a href="{{ route('user.dashboard') }}"
       class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 text-sm">
        Kembali ke Dashboard
    </a>
    <a href="{{ route('user.exam.history') }}"
       class="px-4 py-2 border rounded hover:bg-gray-50 text-sm">
        Lihat Riwayat
    </a>
</div>
@endsection