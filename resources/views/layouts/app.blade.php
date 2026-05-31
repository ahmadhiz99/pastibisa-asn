<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - @yield('title', 'Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    {{-- Navbar --}}
    <nav class="bg-white shadow px-6 py-4 flex justify-between items-center">
        <a href="{{ route('user.dashboard') }}" class="font-bold text-blue-600 text-lg">
            CAT CPNS
        </a>
        <div class="flex gap-4 items-center">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="text-sm text-gray-600 hover:text-blue-600">Admin Panel</a>
                @endif
                <a href="{{ route('user.exam.tryout.index') }}" class="text-sm text-gray-600 hover:text-blue-600">Tryout</a>
                <a href="{{ route('user.exam.mandiri.form') }}" class="text-sm text-gray-600 hover:text-blue-600">Latihan</a>
                <a href="{{ route('user.materials.index') }}" class="text-sm text-gray-600 hover:text-blue-600">Materi</a>
                <a href="{{ route('user.exam.history') }}" class="text-sm text-gray-600 hover:text-blue-600">Riwayat</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm text-red-500 hover:text-red-700">Logout</button>
                </form>
            @endauth
        </div>
    </nav>

    {{-- Flash Messages --}}
    <div class="max-w-6xl mx-auto mt-4 px-4">
        @foreach(['success','warning','info','error'] as $type)
            @if(session($type))
                <div class="mb-3 p-3 rounded text-sm
                    {{ $type === 'success' ? 'bg-green-100 text-green-800' : '' }}
                    {{ $type === 'warning' ? 'bg-yellow-100 text-yellow-800' : '' }}
                    {{ $type === 'info'    ? 'bg-blue-100 text-blue-800' : '' }}
                    {{ $type === 'error'   ? 'bg-red-100 text-red-800' : '' }}">
                    {{ session($type) }}
                </div>
            @endif
        @endforeach
    </div>

    {{-- Content --}}
    <main class="max-w-6xl mx-auto px-4 py-6">
        @yield('content')
    </main>

</body>
</html>