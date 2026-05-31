@extends('layouts.admin')
@section('title', 'Paket Tryout')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-bold">Paket Tryout</h1>
    <a href="{{ route('admin.exams.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
        + Tambah Paket
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-4 py-3 text-left">Judul</th>
                <th class="px-4 py-3 text-left">Durasi</th>
                <th class="px-4 py-3 text-left">Jumlah Soal</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($exams as $exam)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">{{ $exam->title }}</td>
                <td class="px-4 py-3">{{ $exam->duration_minutes }} menit</td>
                <td class="px-4 py-3">{{ $exam->questions_count }} soal</td>
                <td class="px-4 py-3">
                    <span class="text-xs px-2 py-1 rounded font-bold
                        {{ $exam->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $exam->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('admin.exams.questions.edit', $exam) }}"
                       class="text-purple-600 hover:underline">Soal</a>
                    <a href="{{ route('admin.exams.edit', $exam) }}"
                       class="text-blue-600 hover:underline">Edit</a>
                    <form method="POST" action="{{ route('admin.exams.destroy', $exam) }}"
                          onsubmit="return confirm('Hapus paket ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 py-6 text-center text-gray-400">
                    Belum ada paket tryout.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection