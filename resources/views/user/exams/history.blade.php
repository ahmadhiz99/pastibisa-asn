@extends('layouts.app')
@section('title', 'Riwayat Ujian')

@section('content')
<h1 class="text-xl font-bold mb-6">Riwayat Ujian</h1>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-600">
            <tr>
                <th class="px-4 py-3 text-left">Tanggal</th>
                <th class="px-4 py-3 text-left">Tipe</th>
                <th class="px-4 py-3 text-left">Paket</th>
                <th class="px-4 py-3 text-left">TWK</th>
                <th class="px-4 py-3 text-left">TIU</th>
                <th class="px-4 py-3 text-left">TKP</th>
                <th class="px-4 py-3 text-left">Total</th>
                <th class="px-4 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($sessions as $session)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">
                    {{ $session->ended_at->format('d/m/Y H:i') }}
                </td>
                <td class="px-4 py-3">
                    <span class="uppercase text-xs font-bold px-2 py-1 rounded
                        {{ $session->session_type === 'tryout' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }}">
                        {{ $session->session_type }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    {{ $session->exam->title ?? 'Latihan Mandiri' }}
                </td>
                <td class="px-4 py-3">{{ $session->examResult->twk_score ?? '-' }}</td>
                <td class="px-4 py-3">{{ $session->examResult->tiu_score ?? '-' }}</td>
                <td class="px-4 py-3">{{ $session->examResult->tkp_score ?? '-' }}</td>
                <td class="px-4 py-3 font-bold">
                    {{ $session->examResult->total_score ?? '-' }}
                </td>
                <td class="px-4 py-3">
                    <a href="{{ route('user.exam.result', $session) }}"
                       class="text-blue-600 hover:underline text-xs">
                        Lihat Detail
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="px-4 py-10 text-center text-gray-400">
                    Belum ada riwayat ujian.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $sessions->links() }}</div>
@endsection