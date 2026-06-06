<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Админ') — MOS Lounge & Bar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-mos-black text-mos-text font-sans antialiased min-h-screen">
    <header class="bg-mos-dark border-b border-mos-border">
        <div class="max-w-4xl mx-auto px-4 py-4 flex items-center justify-between">
            <div>
                <a href="{{ route('admin.dashboard') }}" class="font-bold">
                    <span class="text-mos-orange">MOS</span> Admin
                </a>
            </div>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('menu') }}" target="_blank" class="text-mos-gray hover:text-mos-orange transition-colors">Сайт ↗</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="text-mos-gray hover:text-red-400 transition-colors">Выйти</button>
                </form>
            </div>
        </div>
        <nav class="max-w-4xl mx-auto px-4 pb-3 flex gap-2 flex-wrap text-sm">
            <a href="{{ route('admin.dashboard') }}"
               class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-mos-orange text-white' : 'bg-mos-card text-mos-gray' }}">
                Главная
            </a>
            <a href="{{ route('admin.dishes.index') }}"
               class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.dishes.*') ? 'bg-mos-orange text-white' : 'bg-mos-card text-mos-gray' }}">
                Блюда
            </a>
            <a href="{{ route('admin.categories.index') }}"
               class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-mos-orange text-white' : 'bg-mos-card text-mos-gray' }}">
                Категории
            </a>
            <a href="{{ route('admin.promotions.index') }}"
               class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.promotions.*') ? 'bg-mos-orange text-white' : 'bg-mos-card text-mos-gray' }}">
                Акции
            </a>
        </nav>
    </header>

    <main class="max-w-4xl mx-auto px-4 py-6">
        @if(session('success'))
            <div class="mb-4 p-3 rounded-lg bg-green-900/40 border border-green-700 text-green-300 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 rounded-lg bg-red-900/40 border border-red-700 text-red-300 text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
