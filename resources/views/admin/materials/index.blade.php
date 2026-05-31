@extends('layouts.admin')
@section('title', 'Materi')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-xl font-bold">Materi Belajar</h1>
    <a href="{{ route('admin.materials.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">
        + Tambah Materi
    </a>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-4 py-3 text-left">Kategori</th>
                <th class="px-4 py-3 text-left">Judul</th>
                <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($materials as $material)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">
                    <span class="uppercase text-xs font-bold px-2 py-1 rounded
                        {{ $material->category === 'twk' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $material->category === 'tiu' ? 'bg-green-100 text-green-700' : '' }}
                        {{ $material->category === 'tkp' ? 'bg-purple-100 text-purple-700' : '' }}">
                        {{ $material->category }}
                    </span>
                </td>
                <td class="px-4 py-3">{{ $material->title }}</td>
                <td class="px-4 py-3 flex gap-2">
                    <a href="{{ route('admin.materials.edit', $material) }}"
                       class="text-blue-600 hover:underline">Edit</a>
                    <form method="POST" action="{{ route('admin.materials.destroy', $material) }}"
                          onsubmit="return confirm('Hapus materi ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:underline">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="px-4 py-6 text-center text-gray-400">Belum ada materi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $materials->links() }}</div>
@endsection