@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h1 class="text-2xl font-bold mb-6">Halo, {{ auth()->user()->name }}!</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <a href="{{ route('user.exam.tryout.index') }}"
       class="bg-blue-600 text-white rounded-lg p-6 hover:bg-blue-700">
        <div class="text-3xl mb-2">📝</div>
        <div class="font-bold text-lg">Tryout Resmi</div>
        <div class="text-sm opacity-80">Simulasi ujian CAT CPNS</div>
    </a>

    <a href="{{ route('user.exam.mandiri.form') }}"
       class="bg-green-600 text-white rounded-lg p-6 hover:bg-green-700">
        <div class="text-3xl mb-2">🎯</div>
        <div class="font-bold text-lg">Latihan Mandiri</div>
        <div class="text-sm opacity-80">Pilih kategori & jumlah soal sendiri</div>
    </a>

    <a href="{{ route('user.materials.index') }}"
       class="bg-purple-600 text-white rounded-lg p-6 hover:bg-purple-700">
        <div class="text-3xl mb-2">📚</div>
        <div class="font-bold text-lg">Materi Belajar</div>
        <div class="text-sm opacity-80">TWK, TIU, TKP</div>
    </a>
</div>

<div class="mt-6">
    <a href="{{ route('user.exam.history') }}" class="text-blue-600 hover:underline text-sm">
        Lihat riwayat ujian →
    </a>
</div>
@endsection