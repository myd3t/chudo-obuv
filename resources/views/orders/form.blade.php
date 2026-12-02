@extends('layouts.app')

@section('title', ($order ? 'Редактирование заказа' : 'Создание заказа') . ' — Чудо Обувь')

@section('content')
@php
    $order = $order ?? null;
    $products = collect($products ?? []);
    $users = collect($users ?? []);
    $isEdit = !empty($order?->id);
    $action = $isEdit ? route('orders.update', $order->id) : route('orders.store');
    $statuses = ['new' => 'Новый', 'processing' => 'В обработке', 'ready' => 'Готов', 'completed' => 'Завершён', 'cancelled' => 'Отменён'];

    $selectedItems = collect(old('items', []));
    if ($selectedItems->isEmpty() && $order) {
        $orderItems = collect($order->items ?? $order->orderItems ?? []);
        $selectedItems = $orderItems->mapWithKeys(function ($item) {
            $variantId = data_get($item, 'variant_id', data_get($item, 'variant.id'));
            $qty = data_get($item, 'quantity', data_get($item, 'qty', 0));
            return $variantId ? [$variantId => $qty] : [];
        });
    }
@endphp

<div class="mb-6">
    <h1 class="text-3xl font-bold">{{ $isEdit ? 'Редактирование заказа' : 'Создание заказа' }}</h1>
    <p class="mt-1 text-stone-600">Заполните данные получателя и выберите позиции заказа.</p>
</div>

<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf

    @if ($isEdit)
        @method('PUT')
    @endif

    {{-- Данные --}}
    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
        <h2 class="text-lg font-semibold">Данные заказа</h2>
        <div class="mt-4 grid gap-4 md:grid-cols-2">

            @if (!$isEdit)
                <div class="md:col-span-2">
                    <label for="user_id" class="mb-1 block text-sm font-medium text-stone-700">Пользователь</label>
                    <select id="user_id" name="user_id" class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                        <option value="">Выберите пользователя</option>
                        @foreach ($users as $u)
                            @php
                                $uFio = trim(($u->last_name ?? '') . ' ' . ($u->first_name ?? '') . ' ' . ($u->patronymic ?? ''));
                                $label = $uFio ?: ($u->login ?? $u->email ?? 'Пользователь #' . $u->id);
                            @endphp
                            <option value="{{ $u->id }}" @selected((string) old('user_id', $order->user_id ?? '') === (string) $u->id)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div>
                <label for="last_name" class="mb-1 block text-sm font-medium text-stone-700">Фамилия</label>
                <input id="last_name" name="last_name" type="text" value="{{ old('last_name', $order->last_name ?? '') }}" required class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
            </div>
            <div>
                <label for="first_name" class="mb-1 block text-sm font-medium text-stone-700">Имя</label>
                <input id="first_name" name="first_name" type="text" value="{{ old('first_name', $order->first_name ?? '') }}" required class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
            </div>
            <div>
                <label for="patronymic" class="mb-1 block text-sm font-medium text-stone-700">Отчество</label>
                <input id="patronymic" name="patronymic" type="text" value="{{ old('patronymic', $order->patronymic ?? '') }}" class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
            </div>
            <div>
                <label for="status" class="mb-1 block text-sm font-medium text-stone-700">Статус</label>
                <select id="status" name="status" class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">

                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $order->status ?? 'new') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </section>

    {{-- Позиции --}}
    <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
        <h2 class="text-lg font-semibold">Позиции заказа</h2>
        <p class="mt-1 text-sm text-stone-600">Укажите количество больше 0 для нужных вариантов. Ключ массива `items` — ID варианта.</p>

        <div class="mt-4 space-y-4">
            @forelse ($products as $product)
                @php
                    $productName = $product->name ?? 'Товар';
                    $variants = collect($product->variants ?? []);
                @endphp
                <div class="rounded-xl border border-stone-200 p-4">
                    <div class="mb-3 font-medium text-stone-900">{{ $productName }}</div>
                    <div class="space-y-2">
                        @forelse ($variants as $variant)
                            @php
                                $vid = $variant->id;
                                $currentQty = (int) ($selectedItems->get($vid, 0));
                                $stock = (int) ($variant->stock ?? $variant->quantity ?? 0);
                                $sizeLabel = $variant->size ?? '-';
                                $price = $variant->price ?? $product->price ?? 0;
                            @endphp
                            <div class="grid gap-2 rounded-lg bg-stone-50 p-3 sm:grid-cols-[1fr_auto_auto] sm:items-center">
                                <label for="item-{{ $vid }}" class="text-sm text-stone-700">
                                    Размер {{ $sizeLabel }} · {{ number_format((float) $price, 0, ',', ' ') }} ₽
                                    <span class="text-stone-500">(на складе: {{ $stock }})</span>
                                </label>

                                <input type="hidden" name="items[{{ $vid }}]" value="0">

                                <input id="item-{{ $vid }}" name="items[{{ $vid }}]" type="number" min="0" max="{{ max($stock, $currentQty, 99) }}" value="{{ old('items.' . $vid, $currentQty) }}" class="w-28 rounded-lg border-stone-300 text-sm shadow-sm focus:border-amber-500 focus:ring-amber-500">
                                <span class="text-xs text-stone-500">ID: {{ $vid }}</span>
                            </div>
                        @empty
                            <div class="text-sm text-stone-500">У товара нет вариантов.</div>
                        @endforelse
                    </div>
                </div>
            @empty
                <div class="rounded-lg bg-stone-50 p-4 text-sm text-stone-500">Нет доступных товаров для формирования заказа.</div>
            @endforelse
        </div>
    </section>

    {{-- Кнопки --}}
    <div class="flex flex-wrap gap-3">
        <button type="submit" class="rounded-lg bg-amber-600 px-5 py-2.5 font-semibold text-white hover:bg-amber-700">{{ $isEdit ? 'Сохранить заказ' : 'Создать заказ' }}</button>
        <a href="{{ Route::has('orders.index') ? route('orders.index') : '#' }}" class="rounded-lg border border-stone-300 px-5 py-2.5 font-medium text-stone-700 hover:bg-stone-50">Отмена</a>
    </div>
</form>
@endsection
