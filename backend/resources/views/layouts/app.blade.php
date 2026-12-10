<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Home') - Academic Task Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
        <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#2563eb">
    <link rel="apple-touch-icon" href="/icons/icon-192.png">
</head>
<body class="bg-gray-50 min-h-screen text-gray-800">
    @auth
    <nav class="bg-white border-b">
        <div class="max-w-5xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-4">
                <span class="font-bold text-blue-600">Task Tracker</span>
                <a href="{{ route('dashboard') }}" class="hover:text-blue-600">Dashboard</a>
                <a href="{{ route('subjects.index') }}" class="hover:text-blue-600">Subjects</a>
                <a href="{{ route('tasks.index') }}" class="hover:text-blue-600">Tasks</a>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="flex items-center">
                @csrf
                <span class="mr-3 text-sm text-gray-500">{{ auth()->user()->name }}</span>
                <button class="text-sm text-red-600 hover:underline">Logout</button>
            </form>
        </div>
    </nav>
    @endauth

    <main class="max-w-5xl mx-auto px-4 py-8">
        @if (session('success'))
            <div class="mb-4 rounded bg-green-100 text-green-800 px-4 py-2">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-4 rounded bg-red-100 text-red-800 px-4 py-2">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
        <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => navigator.serviceWorker.register('/sw.js'));
        }
    </script>
    @stack('scripts')
</body>
</html>