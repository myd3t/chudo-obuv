@extends('layouts.app')

@section('title', 'Регистрация — Чудо Обувь')

@section('content')
<div class="mx-auto max-w-2xl rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200 md:p-8">
    <h1 class="text-2xl font-bold">Регистрация</h1>
    <p class="mt-2 text-sm text-stone-600">Создайте аккаунт, чтобы оформлять заказы и использовать фильтры каталога.</p>

    {{-- Форма --}}
    <form method="POST" action="{{ route('register.store') }}" class="mt-6 grid gap-4 md:grid-cols-2">
        @csrf
        <div class="md:col-span-2">
            <label for="login" class="mb-1 block text-sm font-medium text-stone-700">Логин</label>
            <input id="login" name="login" type="text" value="{{ old('login') }}" required class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <div>
            <label for="last_name" class="mb-1 block text-sm font-medium text-stone-700">Фамилия</label>
            <input id="last_name" name="last_name" type="text" value="{{ old('last_name') }}" required class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <div>
            <label for="first_name" class="mb-1 block text-sm font-medium text-stone-700">Имя</label>
            <input id="first_name" name="first_name" type="text" value="{{ old('first_name') }}" required class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <div class="md:col-span-2">
            <label for="patronymic" class="mb-1 block text-sm font-medium text-stone-700">Отчество</label>
            <input id="patronymic" name="patronymic" type="text" value="{{ old('patronymic') }}" class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <div>
            <label for="phone" class="mb-1 block text-sm font-medium text-stone-700">Телефон</label>
            <input id="phone" name="phone" type="text" value="{{ old('phone') }}" required class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <div>
            <label for="email" class="mb-1 block text-sm font-medium text-stone-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <div>
            <label for="password" class="mb-1 block text-sm font-medium text-stone-700">Пароль</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
        </div>

        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-medium text-stone-700">Подтверждение пароля</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <div class="md:col-span-2 flex flex-wrap items-center gap-3 pt-2">
            <button type="submit" class="rounded-lg bg-amber-600 px-5 py-2.5 font-semibold text-white hover:bg-amber-700">Зарегистрироваться</button>
            <a href="{{ Route::has('login') ? route('login') : '#' }}" class="text-sm text-stone-600 hover:text-amber-700">Уже есть аккаунт? Войти</a>
        </div>
    </form>
</div>
@endsection
