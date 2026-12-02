@extends('layouts.app')

@section('title', 'Смена пароля — Чудо Обувь')

@section('content')
<div class="mx-auto max-w-md rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200 md:p-8">
    <h1 class="text-2xl font-bold">Смена пароля</h1>
    <p class="mt-2 text-sm text-stone-600">Для безопасности укажите текущий пароль и новый пароль.</p>

    {{-- Форма --}}
    <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label for="current_password" class="mb-1 block text-sm font-medium text-stone-700">Текущий пароль</label>
            <input id="current_password" name="current_password" type="password" required autocomplete="current-password" class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <div>
            <label for="password" class="mb-1 block text-sm font-medium text-stone-700">Новый пароль</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
        </div>

        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-medium text-stone-700">Подтверждение пароля</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <div class="flex gap-3">
            <button type="submit" class="rounded-lg bg-amber-600 px-5 py-2.5 font-semibold text-white hover:bg-amber-700">Обновить пароль</button>
            <a href="{{ Route::has('profile.show') ? route('profile.show') : '#' }}" class="rounded-lg border border-stone-300 px-5 py-2.5 font-medium text-stone-700 hover:bg-stone-50">Назад</a>
        </div>
    </form>
</div>
@endsection
