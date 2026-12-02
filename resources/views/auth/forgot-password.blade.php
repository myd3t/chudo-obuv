@extends('layouts.app')

@section('title', 'Восстановление пароля — Чудо Обувь')

@section('content')
<div class="mx-auto max-w-md rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200 md:p-8">
    <h1 class="text-2xl font-bold">Восстановление пароля</h1>
    <p class="mt-2 text-sm text-stone-600">Укажите email, на который нужно отправить инструкцию по восстановлению.</p>

    {{-- Форма --}}
    <form method="POST" action="{{ route('password.request.store') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label for="email" class="mb-1 block text-sm font-medium text-stone-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <button type="submit" class="w-full rounded-lg bg-amber-600 px-4 py-2.5 font-semibold text-white hover:bg-amber-700">Отправить</button>
    </form>

    {{-- Демо-токен --}}
    @if (session('token'))
        <div class="mt-6 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
            <p class="font-medium">Токен для сброса получен (демо):</p>
            <p class="mt-1 break-all font-mono text-xs">{{ session('token') }}</p>
            <a href="{{ route('password.reset.show', session('token')) }}" class="mt-3 inline-flex rounded-lg bg-amber-600 px-4 py-2 text-white hover:bg-amber-700">Перейти к сбросу пароля</a>
        </div>
    @endif

    <div class="mt-6 text-sm">
        <a href="{{ Route::has('login') ? route('login') : '#' }}" class="text-amber-700 hover:underline">Вернуться ко входу</a>
    </div>
</div>
@endsection
