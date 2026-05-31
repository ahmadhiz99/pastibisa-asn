<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-gray-800 text-white px-6 py-4 flex justify-between items-center">
        <span class="font-bold">CAT CPNS — Admin Panel</span>
        <div class="flex gap-4 text-sm">
            <a href="{{ route('admin.questions.index') }}" class="hover:text-yellow-300">Bank Soal</a>
            <a href="{{ route('admin.exams.index') }}" class="hover:text-yellow-300">Paket Tryout</a>
            <a href="{{ route('admin.materials.index') }}" class="hover:text-yellow-300">Materi</a>
            <a href="{{ route('user.dashboard') }}" class="hover:text-yellow-300">← User View</a>
        </div>
    </nav>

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

    <main class="max-w-6xl mx-auto px-4 py-6">
        @yield('content')
    </main>

</body>
</html>