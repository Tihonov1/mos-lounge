<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#050505">
    <title>@yield('title', 'MOS Lounge & Bar')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="page">
        <div class="page-inner">
            <header class="hero">
                <p class="hero-eyebrow">Lounge & Bar</p>
                <h1 class="hero-title">
                    MOS
                    <span>меню заведения</span>
                </h1>
                <div class="hero-meta">
                    <span class="hero-meta-dot"></span>
                    <span>Сергиев Посад, ул. Глинки, 27</span>
                </div>
                <div class="hero-meta" style="margin-top:0.35rem">
                    <span>+7 (986) 666-88-33</span>
                    <span>·</span>
                    <span>@mos.s.posad</span>
                </div>
            </header>

            <main class="main">
                @yield('content')
            </main>

            <p class="footnote">Заказ через приложение недоступен — обратитесь к официанту</p>
        </div>

        <nav class="dock" aria-label="Навигация">
            <div class="dock-inner">
                <a href="{{ route('menu') }}"
                   class="dock-link {{ request()->routeIs('menu') ? 'dock-link--active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/>
                    </svg>
                    Меню
                </a>
                <a href="{{ route('promotions') }}"
                   class="dock-link {{ request()->routeIs('promotions') ? 'dock-link--active' : '' }}">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    Акции
                </a>
            </div>
        </nav>
    </div>
</body>
</html>
