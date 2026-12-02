@extends('layouts.app')

@section('title', 'Заказы — Чудо Обувь')

@section('content')
@php
    $orders = $orders ?? collect();
    $user = Auth::user();
    $canManage = $user && method_exists($user, 'canManageOrders') ? $user->canManageOrders() : false;
    $isAdmin = $user && method_exists($user, 'isAdmin') ? $user->isAdmin() : false;
@endphp

<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-3xl font-bold">Заказы</h1>
        <p class="mt-1 text-stone-600">{{ $canManage || $isAdmin ? 'Управление заказами магазина.' : 'История ваших заказов.' }}</p>
    </div>

    {{-- Создание --}}
    @if (($canManage || $isAdmin) && Route::has('orders.create'))
        <a href="{{ route('orders.create') }}" class="inline-flex rounded-lg bg-amber-600 px-4 py-2.5 font-medium text-white hover:bg-amber-700">Создать заказ</a>
    @endif
</div>

{{-- Таблица --}}
<div class="overflow-x-auto rounded-2xl bg-white shadow-sm ring-1 ring-stone-200">
    <table class="min-w-full divide-y divide-stone-200 text-sm">
        <thead class="bg-stone-50 text-left text-stone-600">
            <tr>
                <th class="px-4 py-3">Дата</th>
                <th class="px-4 py-3">ФИО</th>
                <th class="px-4 py-3">Статус</th>
                <th class="px-4 py-3">Сумма</th>
                <th class="px-4 py-3">Действия</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">

            @forelse ($orders as $order)
                @php
                    $fio = trim(($order->last_name ?? '') . ' ' . ($order->first_name ?? '') . ' ' . ($order->patronymic ?? ''));
                    $date = optional($order->created_at)->format('d.m.Y H:i') ?? ($order->date ?? '—');
                @endphp
                <tr>
                    <td class="px-4 py-3 whitespace-nowrap">{{ $date }}</td>
                    <td class="px-4 py-3">{{ $fio ?: '—' }}</td>
                    <td class="px-4 py-3">{{ $order->status ?? '—' }}</td>
                    <td class="px-4 py-3 font-medium whitespace-nowrap">{{ number_format((float) ($order->total ?? 0), 0, ',', ' ') }} ₽</td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-2">

                            @if (Route::has('orders.show'))
                                <a href="{{ route('orders.show', $order->id) }}" class="rounded-md border border-stone-300 px-3 py-1.5 hover:bg-stone-50">Просмотр</a>
                            @endif
                            @if (($canManage || $isAdmin) && Route::has('orders.edit'))
                                <a href="{{ route('orders.edit', $order->id) }}" class="rounded-md border border-amber-300 px-3 py-1.5 text-amber-700 hover:bg-amber-50">Редактировать</a>
                            @endif

                            {{-- Удаление --}}
                            @if (($canManage || $isAdmin) && Route::has('orders.destroy'))
                                <form method="POST" action="{{ route('orders.destroy', $order->id) }}" onsubmit="return confirm('Удалить заказ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-md border border-red-300 px-3 py-1.5 text-red-700 hover:bg-red-50">Удалить</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-stone-500">Заказы не найдены.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
