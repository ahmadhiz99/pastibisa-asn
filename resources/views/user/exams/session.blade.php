@extends('layouts.app')
@section('title', 'Sesi Ujian')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="font-bold text-lg">
        {{ $session->session_type === 'tryout' ? $session->exam->title : 'Latihan Mandiri' }}
    </h1>

    {{-- Timer --}}
    @if($session->getRemainingSeconds() !== null)
    <div class="bg-red-100 text-red-700 font-bold px-4 py-2 rounded text-lg" id="timer">
        {{ gmdate('H:i:s', $session->getRemainingSeconds()) }}
    </div>
    @else
    <div class="bg-gray-100 text-gray-600 px-4 py-2 rounded text-sm">Mode Santai</div>
    @endif
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Daftar Nomor Soal --}}
    <div class="bg-white rounded-lg shadow p-4">
        <p class="text-sm font-medium mb-3">Navigasi Soal</p>
        <div class="grid grid-cols-5 gap-1">
            @foreach($questions as $i => $q)
            <button onclick="showQuestion({{ $i }})"
                    id="nav-{{ $i }}"
                    class="text-xs py-1 rounded border
                        {{ isset($userAnswers[$q->id]) ? 'bg-blue-500 text-white' : 'bg-gray-100' }}
                        {{ in_array($q->id, $flaggedIds) ? 'ring-2 ring-yellow-400' : '' }}">
                {{ $i + 1 }}
            </button>
            @endforeach
        </div>
        <div class="mt-3 text-xs text-gray-500 space-y-1">
            <div><span class="inline-block w-3 h-3 bg-blue-500 rounded mr-1"></span>Sudah dijawab</div>
            <div><span class="inline-block w-3 h-3 bg-gray-200 rounded border mr-1"></span>Belum dijawab</div>
            <div><span class="inline-block w-3 h-3 border-2 border-yellow-400 rounded mr-1"></span>Ragu-ragu</div>
        </div>
    </div>

    {{-- Area Soal --}}
    <div class="lg:col-span-2 space-y-4">
        @foreach($questions as $i => $q)
        <div id="question-{{ $i }}" class="{{ $i > 0 ? 'hidden' : '' }} bg-white rounded-lg shadow p-6">
            <p class="text-xs text-gray-400 mb-1">
                Soal {{ $i + 1 }} dari {{ $questions->count() }} —
                <span class="uppercase font-bold">{{ $q->category }}</span>
            </p>
            <p class="font-medium mb-4">{{ $q->question_text }}</p>

            <div class="space-y-2" id="options-{{ $q->id }}">
                @foreach($q->options as $key => $text)
                <label class="flex items-start gap-3 p-3 rounded border cursor-pointer hover:bg-gray-50
                              {{ ($userAnswers[$q->id] ?? '') === $key ? 'border-blue-500 bg-blue-50' : '' }}">
                    <input type="radio" name="answer_{{ $q->id }}" value="{{ $key }}"
                           {{ ($userAnswers[$q->id] ?? '') === $key ? 'checked' : '' }}
                           onchange="saveAnswer({{ $session->id }}, {{ $q->id }}, '{{ $key }}', {{ $i }})"
                           class="mt-0.5">
                    <span><strong>{{ $key }}.</strong> {{ $text }}</span>
                </label>
                @endforeach
            </div>

            <div class="flex gap-3 mt-4">
                <button onclick="toggleFlag({{ $session->id }}, {{ $q->id }}, {{ $i }})"
                        id="flag-btn-{{ $i }}"
                        class="text-sm px-3 py-1 rounded border
                               {{ in_array($q->id, $flaggedIds) ? 'bg-yellow-100 border-yellow-400 text-yellow-700' : 'text-gray-500' }}">
                    ⚑ {{ in_array($q->id, $flaggedIds) ? 'Ragu-ragu' : 'Tandai Ragu' }}
                </button>

                @if(!$loop->last)
                <button onclick="showQuestion({{ $i + 1 }})"
                        class="text-sm px-4 py-1 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Lanjut →
                </button>
                @endif
            </div>
        </div>
        @endforeach

        {{-- Tombol Submit --}}
        <form method="POST" action="{{ route('user.exam.submit', $session) }}"
              onsubmit="return confirm('Submit ujian sekarang? Jawaban tidak dapat diubah.')">
            @csrf
            <button type="submit"
                    class="w-full bg-red-600 text-white py-3 rounded-lg font-bold hover:bg-red-700">
                Submit Ujian
            </button>
        </form>
    </div>
</div>

<script>
// ── Navigasi soal ──────────────────────────────────────────────────────────────
function showQuestion(index) {
    document.querySelectorAll('[id^="question-"]').forEach(el => el.classList.add('hidden'));
    document.getElementById('question-' + index)?.classList.remove('hidden');
}

// ── Simpan jawaban via fetch ───────────────────────────────────────────────────
function saveAnswer(sessionId, questionId, option, navIndex) {
    fetch(`/dashboard/sesi/${sessionId}/jawab`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ question_id: questionId, chosen_option: option }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.time_up) {
            alert('Waktu habis! Ujian disubmit otomatis.');
            window.location.reload();
            return;
        }
        // Update warna tombol navigasi
        const navBtn = document.getElementById('nav-' + navIndex);
        if (navBtn) navBtn.classList.add('bg-blue-500', 'text-white');
    });
}

// ── Toggle ragu-ragu ───────────────────────────────────────────────────────────
function toggleFlag(sessionId, questionId, navIndex) {
    const btn = document.getElementById('flag-btn-' + navIndex);
    const isFlagged = btn.classList.contains('bg-yellow-100');

    fetch(`/dashboard/sesi/${sessionId}/jawab`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ question_id: questionId, is_flagged: !isFlagged }),
    }).then(() => {
        btn.classList.toggle('bg-yellow-100', !isFlagged);
        btn.classList.toggle('border-yellow-400', !isFlagged);
        btn.classList.toggle('text-yellow-700', !isFlagged);
        btn.textContent = !isFlagged ? '⚑ Ragu-ragu' : '⚑ Tandai Ragu';

        const navBtn = document.getElementById('nav-' + navIndex);
        if (navBtn) navBtn.classList.toggle('ring-2', !isFlagged);
        if (navBtn) navBtn.classList.toggle('ring-yellow-400', !isFlagged);
    });
}

// ── Countdown Timer (display only — validasi tetap di server) ─────────────────
@if($session->getRemainingSeconds() !== null)
let remaining = {{ $session->getRemainingSeconds() }};
const timerEl = document.getElementById('timer');

setInterval(() => {
    if (remaining <= 0) {
        timerEl.textContent = '00:00:00';
        return;
    }
    remaining--;
    const h = String(Math.floor(remaining / 3600)).padStart(2, '0');
    const m = String(Math.floor((remaining % 3600) / 60)).padStart(2, '0');
    const s = String(remaining % 60).padStart(2, '0');
    timerEl.textContent = `${h}:${m}:${s}`;
    if (remaining <= 60) timerEl.classList.add('text-red-700');
}, 1000);
@endif
</script>
@endsection