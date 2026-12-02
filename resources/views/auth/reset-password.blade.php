@extends('layouts.app')

@section('title', 'Сброс пароля — Чудо Обувь')

@section('content')

@php $tokenValue = $token ?? request()->route('token') ?? old('token'); @endphp
<div class="mx-auto max-w-md rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200 md:p-8">
    <h1 class="text-2xl font-bold">Новый пароль</h1>
    <p class="mt-2 text-sm text-stone-600">Укажите email и новый пароль для аккаунта.</p>

    {{-- Токен --}}
    @if ($tokenValue)
        <div class="mt-4 rounded-lg bg-stone-100 px-3 py-2 text-xs text-stone-600">Токен сброса: <span class="font-mono break-all">{{ $tokenValue }}</span></div>
    @endif

    {{-- Форма --}}
    <form method="POST" action="{{ route('password.reset.store') }}" class="mt-6 space-y-4">
        @csrf

        <input type="hidden" name="token" value="{{ $tokenValue }}">
        <div>
            <label for="email" class="mb-1 block text-sm font-medium text-stone-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <div>
            <label for="password" class="mb-1 block text-sm font-medium text-stone-700">Новый пароль</label>
            <input id="password" name="password" type="password" required autocomplete="new-password" class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
        </div>

        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-medium text-stone-700">Подтверждение пароля</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <button type="submit" class="w-full rounded-lg bg-amber-600 px-4 py-2.5 font-semibold text-white hover:bg-amber-700">Сохранить пароль</button>
    </form>
</div>
@endsection
