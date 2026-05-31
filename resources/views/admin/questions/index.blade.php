@extends('layouts.admin')
@section('title', 'Bank Soal')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-bold">Bank Soal</h1>
    <a href="{{ route('admin.questions.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
        + Tambah Soal
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-4 py-3 text-left">#</th>
                <th class="px-4 py-3 text-left">Kategori</th>
                <th class="px-4 py-3 text-left">Pertanyaan</th>
                <th class="px-4 py-3 text-left">Jawaban</th>
                <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($questions as $q)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">{{ $loop->iteration }}</td>
                <td class="px-4 py-3">
                    <span class="uppercase font-bold text-xs px-2 py-1 rounded
                        {{ $q->category === 'twk' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $q->category === 'tiu' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $q->category === 'tkp' ? 'bg-purple-100 text-purple-700' : '' }}">
                        {{ $q->category }}
                    </span>
                </td>
                <td class="px-4 py-3 max-w-xs truncate">{{ $q->question_text }}</td>
                <td class="px-4 py-3 font-bold">{{ $q->correct_answer }}</td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('admin.questions.edit', $q) }}"
                       class="text-blue-600 hover:underline">Edit</a>
                    <form method="POST" action="{{ route('admin.questions.destroy', $q) }}"
                          onsubmit="return confirm('Hapus soal ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-4 py-6 text-center text-gray-400">
                    Belum ada soal. Tambahkan soal pertama.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $questions->links() }}</div>
@endsection