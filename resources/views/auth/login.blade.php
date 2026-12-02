@extends('layouts.app')

@section('title', 'Вход — Чудо Обувь')

@section('content')
<div class="mx-auto max-w-md rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200 md:p-8">
    <h1 class="text-2xl font-bold">Вход в аккаунт</h1>
    <p class="mt-2 text-sm text-stone-600">Введите логин, телефон или email и пароль.</p>

    {{-- Форма --}}
    <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label for="identity" class="mb-1 block text-sm font-medium text-stone-700">Логин / телефон / email</label>

            <input id="identity" name="identity" type="text" value="{{ old('identity') }}" required autocomplete="username" class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
            <p class="mt-1 text-xs text-stone-500">Можно использовать логин, номер телефона или email.</p>
        </div>
        <div>
            <label for="password" class="mb-1 block text-sm font-medium text-stone-700">Пароль</label>
            <input id="password" name="password" type="password" required autocomplete="current-password" class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <button type="submit" class="w-full rounded-lg bg-amber-600 px-4 py-2.5 font-semibold text-white hover:bg-amber-700">Войти</button>
    </form>

    {{-- Ссылки --}}
    <div class="mt-6 flex flex-col gap-2 text-sm text-stone-600">
        <a href="{{ Route::has('password.request') ? route('password.request') : '#' }}" class="text-amber-700 hover:underline">Забыли пароль?</a>
        <p>Нет аккаунта? <a href="{{ Route::has('register') ? route('register') : '#' }}" class="font-medium text-amber-700 hover:underline">Зарегистрироваться</a></p>
    </div>
</div>
@endsection
