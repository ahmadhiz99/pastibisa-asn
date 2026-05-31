@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard Admin</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <a href="{{ route('admin.questions.index') }}"
       class="bg-white rounded-lg shadow p-6 hover:shadow-md">
        <div class="text-3xl mb-2">📝</div>
        <div class="font-bold">Bank Soal</div>
        <div class="text-sm text-gray-500">Kelola soal TWK, TIU, TKP</div>
    </a>

    <a href="{{ route('admin.exams.index') }}"
       class="bg-white rounded-lg shadow p-6 hover:shadow-md">
        <div class="text-3xl mb-2">📦</div>
        <div class="font-bold">Paket Tryout</div>
        <div class="text-sm text-gray-500">Susun paket ujian resmi</div>
    </a>

    <a href="{{ route('admin.materials.index') }}"
       class="bg-white rounded-lg shadow p-6 hover:shadow-md">
        <div class="text-3xl mb-2">📚</div>
        <div class="font-bold">Materi Belajar</div>
        <div class="text-sm text-gray-500">Kelola konten materi</div>
    </a>
</div>
@endsection