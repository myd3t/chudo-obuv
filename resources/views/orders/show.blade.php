@extends('layouts.app')

@section('title', 'Заказ — Чудо Обувь')

@section('content')
@php
    $user = Auth::user();
    $canManage = $user && method_exists($user, 'canManageOrders') ? $user->canManageOrders() : false;
    $isAdmin = $user && method_exists($user, 'isAdmin') ? $user->isAdmin() : false;
    $fio = trim(($order->last_name ?? '') . ' ' . ($order->first_name ?? '') . ' ' . ($order->patronymic ?? ''));
    $items = collect($order->items ?? $order->orderItems ?? []);
    $statuses = ['new' => 'Новый', 'processing' => 'В обработке', 'ready' => 'Готов', 'completed' => 'Завершён', 'cancelled' => 'Отменён'];
@endphp

<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
    <div>
        <h1 class="text-3xl font-bold">Заказ #{{ $order->id ?? '—' }}</h1>
        <p class="mt-1 text-stone-600">Детали заказа и состав.</p>
    </div>
    {{-- Действия --}}
    <div class="flex flex-wrap gap-2">
        @if (($canManage || $isAdmin) && Route::has('orders.edit'))
            <a href="{{ route('orders.edit', $order->id) }}" class="rounded-lg border border-amber-300 px-4 py-2 text-sm font-medium text-amber-700 hover:bg-amber-50">Редактировать</a>
        @endif
        @if (($canManage || $isAdmin) && Route::has('orders.destroy'))
            <form method="POST" action="{{ route('orders.destroy', $order->id) }}" onsubmit="return confirm('Удалить заказ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg border border-red-300 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-50">Удалить</button>
            </form>
        @endif
    </div>
</div>

<div class="grid gap-6 lg:grid-cols-3">
    {{-- Информация --}}
    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200 lg:col-span-1">
        <h2 class="text-lg font-semibold">Информация</h2>
        <dl class="mt-4 space-y-3 text-sm">

            <div><dt class="text-stone-500">Дата</dt><dd class="font-medium">{{ optional($order->order_date)->format('d.m.Y H:i') ?: '—' }}</dd></div>
            <div><dt class="text-stone-500">ФИО</dt><dd class="font-medium">{{ $fio ?: '—' }}</dd></div>
            <div><dt class="text-stone-500">Статус</dt><dd class="font-medium">{{ $statuses[$order->status ?? ''] ?? ($order->status ?? '—') }}</dd></div>
            <div><dt class="text-stone-500">Сумма</dt><dd class="text-lg font-bold text-amber-700">{{ number_format((float) ($order->total ?? 0), 0, ',', ' ') }} ₽</dd></div>
        </dl>

        {{-- Статус --}}
        @if (($canManage || $isAdmin) && Route::has('orders.status'))
            <form method="POST" action="{{ route('orders.status', $order->id) }}" class="mt-6 space-y-3 border-t border-stone-100 pt-4">
                @csrf
                @method('PATCH')
                <label for="status" class="block text-sm font-medium text-stone-700">Изменить статус</label>
                <select id="status" name="status" class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">

                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(($order->status ?? '') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <button type="submit" class="w-full rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white hover:bg-stone-700">Обновить статус</button>
            </form>
        @endif
    </section>

    {{-- Состав --}}
    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200 lg:col-span-2">
        <h2 class="text-lg font-semibold">Состав заказа</h2>
        <div class="mt-4 overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200 text-sm">
                <thead class="text-left text-stone-500">
                    <tr>
                        <th class="py-3 pr-4">Товар</th>
                        <th class="py-3 pr-4">Размер</th>
                        <th class="py-3 pr-4">Кол-во</th>
                        <th class="py-3 pr-4">Цена</th>
                        <th class="py-3">Сумма</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">

                    @forelse ($items as $item)
                        @php
                            $productName = $item->variant?->product?->name ?? $item->product?->name ?? $item->name ?? 'Товар';
                            $sizeVal = $item->variant?->size ?? '-';
                            $qty = (int) ($item->quantity ?? 1);
                            $price = (float) ($item->price ?? $item->variant?->product?->price ?? 0);
                            $line = $price * $qty;
                        @endphp
                        <tr>
                            <td class="py-3 pr-4">{{ $productName }}</td>
                            <td class="py-3 pr-4">{{ $sizeVal }}</td>
                            <td class="py-3 pr-4">{{ $qty }}</td>
                            <td class="py-3 pr-4">{{ number_format($price, 0, ',', ' ') }} ₽</td>
                            <td class="py-3 font-medium">{{ number_format($line, 0, ',', ' ') }} ₽</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-6 text-center text-stone-500">Позиции заказа не найдены.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
