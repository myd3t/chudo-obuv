@extends('layouts.app')

@section('title', 'Профиль — Чудо Обувь')

@section('content')
@php
    $user = $user ?? Auth::user();
    $orders = $orders ?? collect();
@endphp
<div class="grid gap-6 lg:grid-cols-3">
    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200 lg:col-span-2">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold">Профиль</h1>
                <p class="text-sm text-stone-600">Обновите личные данные для оформления заказов.</p>
            </div>
            <a href="{{ Route::has('profile.password') ? route('profile.password') : '#' }}" class="inline-flex rounded-lg border border-stone-300 px-4 py-2 text-sm font-medium hover:bg-stone-50">Сменить пароль</a>
        </div>

        {{-- Данные --}}
        <form method="POST" action="{{ route('profile.update') }}" class="mt-6 grid gap-4 md:grid-cols-2">
            @csrf
            @method('PUT')

            <div class="md:col-span-2">
                <label for="login" class="mb-1 block text-sm font-medium text-stone-700">Логин</label>
                <input id="login" name="login" type="text" value="{{ old('login', $user->login ?? '') }}" required class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
            </div>
            <div>
                <label for="last_name" class="mb-1 block text-sm font-medium text-stone-700">Фамилия</label>
                <input id="last_name" name="last_name" type="text" value="{{ old('last_name', $user->last_name ?? '') }}" required class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
            </div>
            <div>
                <label for="first_name" class="mb-1 block text-sm font-medium text-stone-700">Имя</label>
                <input id="first_name" name="first_name" type="text" value="{{ old('first_name', $user->first_name ?? '') }}" required class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
            </div>
            <div class="md:col-span-2">
                <label for="patronymic" class="mb-1 block text-sm font-medium text-stone-700">Отчество</label>
                <input id="patronymic" name="patronymic" type="text" value="{{ old('patronymic', $user->patronymic ?? '') }}" class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
            </div>
            <div>
                <label for="phone" class="mb-1 block text-sm font-medium text-stone-700">Телефон</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone ?? '') }}" required class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
            </div>
            <div>
                <label for="email" class="mb-1 block text-sm font-medium text-stone-700">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email ?? '') }}" required class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="rounded-lg bg-amber-600 px-5 py-2.5 font-semibold text-white hover:bg-amber-700">Сохранить изменения</button>
            </div>
        </form>
    </section>

    {{-- Аккаунт --}}
    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
        <h2 class="text-lg font-semibold">Аккаунт</h2>
        <dl class="mt-4 space-y-3 text-sm">
            <div><dt class="text-stone-500">Логин</dt><dd class="font-medium">{{ $user->login ?? '—' }}</dd></div>
            <div><dt class="text-stone-500">Email</dt><dd class="font-medium">{{ $user->email ?? '—' }}</dd></div>
            <div><dt class="text-stone-500">Телефон</dt><dd class="font-medium">{{ $user->phone ?? '—' }}</dd></div>
        </dl>
    </section>
</div>

{{-- Заказы --}}
<section class="mt-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
    <h2 class="text-xl font-semibold">Мои заказы</h2>
    <div class="mt-4 overflow-x-auto">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <thead>
                <tr class="text-left text-stone-500">
                    <th class="py-3 pr-4">Дата</th>
                    <th class="py-3 pr-4">ФИО</th>
                    <th class="py-3 pr-4">Сумма</th>
                    <th class="py-3 pr-4">Статус</th>
                    <th class="py-3">Действие</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">

                @forelse ($orders as $order)
                    @php
                        $fio = trim(($order->last_name ?? '') . ' ' . ($order->first_name ?? '') . ' ' . ($order->patronymic ?? ''));
                        $date = optional($order->created_at)->format('d.m.Y H:i') ?? ($order->date ?? '—');
                        $status = $order->status ?? '—';
                    @endphp
                    <tr>
                        <td class="py-3 pr-4">{{ $date }}</td>
                        <td class="py-3 pr-4">{{ $fio ?: '—' }}</td>
                        <td class="py-3 pr-4 font-medium">{{ number_format((float) ($order->total ?? 0), 0, ',', ' ') }} ₽</td>
                        <td class="py-3 pr-4">{{ $status }}</td>
                        <td class="py-3">
                            @if (Route::has('orders.show'))
                                <a href="{{ route('orders.show', $order->id) }}" class="text-amber-700 hover:underline">Открыть</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-6 text-center text-stone-500">У вас пока нет заказов.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
