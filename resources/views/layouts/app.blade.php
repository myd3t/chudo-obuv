<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Чудо Обувь')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="min-h-screen bg-stone-50 text-stone-900">

@php
    $cart = session('cart', []);
    $cartCount = 0;
    if (is_array($cart)) {
        foreach ($cart as $qty) {
            $cartCount += is_numeric($qty) ? (int) $qty : 0;
        }
    }
    $user = Auth::user();
@endphp
    {{-- Шапка --}}
    <header class="border-b border-stone-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-4 md:flex-row md:items-center md:justify-between">

            <a href="{{ Route::has('home') ? route('home') : url('/') }}" class="text-2xl font-bold tracking-tight text-amber-700">Чудо Обувь</a>
            <nav class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm font-medium">
                <a href="{{ Route::has('home') ? route('home') : url('/') }}" class="hover:text-amber-700">Главная</a>
                <a href="{{ Route::has('catalog.index') ? route('catalog.index') : url('/catalog') }}" class="hover:text-amber-700">Каталог</a>
                <a href="{{ Route::has('cart.index') ? route('cart.index') : '#' }}" class="hover:text-amber-700">Корзина
                    <span class="ml-1 inline-flex min-w-6 items-center justify-center rounded-full bg-amber-100 px-2 py-0.5 text-xs text-amber-800">{{ $cartCount }}</span>
                </a>

                {{-- Меню --}}
                @auth
                    <a href="{{ Route::has('orders.index') ? route('orders.index') : '#' }}" class="hover:text-amber-700">Заказы</a>
                    <a href="{{ Route::has('profile.show') ? route('profile.show') : '#' }}" class="hover:text-amber-700">Профиль</a>

                    <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}" class="inline">
                        @csrf
                        <button type="submit" class="rounded-md border border-stone-300 px-3 py-1.5 hover:bg-stone-100">Выйти</button>
                    </form>
                @else
                    <a href="{{ Route::has('login') ? route('login') : '#' }}" class="hover:text-amber-700">Вход</a>
                    <a href="{{ Route::has('register') ? route('register') : '#' }}" class="rounded-md bg-amber-600 px-3 py-1.5 text-white hover:bg-amber-700">Регистрация</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8">

        {{-- Сообщения --}}
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800">{{ session('error') }}</div>
        @endif

        {{-- Ошибки --}}
        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800">
                <p class="font-semibold">Проверьте введённые данные:</p>
                <ul class="mt-2 list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Страница --}}
        @yield('content')
    </main>

    <footer class="border-t border-stone-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-6 text-sm text-stone-500">
            © {{ date('Y') }} Чудо Обувь. Магазин качественной обуви.
        </div>
    </footer>
</body>
</html>
