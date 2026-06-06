<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вход — MOS Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="admin-page font-sans antialiased text-mos-text">
    <div class="w-full max-w-sm">
        <div class="text-center mb-8">
            <p class="text-mos-orange text-xs font-bold tracking-widest uppercase mb-2">Admin</p>
            <h1 class="text-2xl font-bold">MOS Lounge & Bar</h1>
            <p class="text-mos-gray text-sm mt-1">Панель управления меню</p>
        </div>

        <form method="POST" action="{{ route('admin.login.submit') }}" class="admin-card p-6 space-y-4">
            @csrf

            @if($errors->any())
                <div class="p-3 rounded-lg bg-red-900/40 border border-red-800 text-red-300 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label for="email" class="block text-sm text-mos-gray mb-1.5">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus class="admin-input">
            </div>

            <div>
                <label for="password" class="block text-sm text-mos-gray mb-1.5">Пароль</label>
                <input type="password" name="password" id="password" required class="admin-input">
            </div>

            <label class="flex items-center gap-2 text-sm text-mos-gray cursor-pointer">
                <input type="checkbox" name="remember" class="rounded">
                Запомнить меня
            </label>

            <button type="submit" class="admin-btn-primary w-full text-sm">Войти</button>
        </form>

        <p class="text-center mt-5">
            <a href="{{ route('menu') }}" class="text-mos-gray text-sm hover:text-mos-orange transition-colors">← На сайт</a>
        </p>
    </div>
</body>
</html>
