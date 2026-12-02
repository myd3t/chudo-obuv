@extends('layouts.app')

@section('title', 'Корзина — Чудо Обувь')

@section('content')

@php
    $items = collect($items ?? []);
    $total = $total ?? $items->sum('line_total');
@endphp

<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-3xl font-bold">Корзина</h1>
        <p class="mt-1 text-stone-600">Проверьте товары перед оформлением заказа.</p>
    </div>
    @if ($items->isNotEmpty())
        {{-- Очистка --}}
        <form method="POST" action="{{ route('cart.clear') }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-lg border border-red-300 px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-50">Очистить корзину</button>
        </form>
    @endif
</div>

@if ($items->isEmpty())
    <div class="rounded-2xl bg-white p-10 text-center shadow-sm ring-1 ring-stone-200">
        <p class="text-stone-600">В корзине пока пусто.</p>
        <a href="{{ Route::has('catalog.index') ? route('catalog.index') : '#' }}" class="mt-4 inline-flex rounded-lg bg-amber-600 px-5 py-2.5 font-medium text-white hover:bg-amber-700">Перейти в каталог</a>
    </div>
@else
    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Товары --}}
        <section class="space-y-4 lg:col-span-2">
            @foreach ($items as $item)
                @php
                    $variant = $item['variant'] ?? null;
                    $product = $item['product'] ?? null;
                    $quantity = (int) ($item['quantity'] ?? 1);
                    $lineTotal = (float) ($item['line_total'] ?? 0);
                    $variantId = $variant->id ?? null;
                    $name = $product->name ?? 'Товар';
                    $size = $variant->size ?? '-';
                    $price = $variant->price ?? $product->price ?? 0;
                @endphp
                <article class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                        <div>
                            <h2 class="text-lg font-semibold">{{ $name }}</h2>
                            <p class="text-sm text-stone-600">Размер: {{ $size }}</p>
                            <p class="text-sm text-stone-600">Цена: {{ number_format((float) $price, 0, ',', ' ') }} ₽</p>
                        </div>
                        <div class="flex flex-col items-start gap-3 md:items-end">
                            <div class="text-lg font-semibold text-amber-700">{{ number_format($lineTotal, 0, ',', ' ') }} ₽</div>
                            @if ($variantId)
                                <div class="flex flex-wrap gap-2">
                                    {{-- Обновление --}}
                                    <form method="POST" action="{{ route('cart.update', $variantId) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <label for="qty-{{ $variantId }}" class="sr-only">Количество</label>
                                        <input id="qty-{{ $variantId }}" name="quantity" type="number" min="1" value="{{ $quantity }}" class="w-20 rounded-lg border-stone-300 text-sm shadow-sm focus:border-amber-500 focus:ring-amber-500">
                                        <button type="submit" class="rounded-lg border border-stone-300 px-3 py-2 text-sm hover:bg-stone-50">Обновить</button>
                                    </form>

                                    {{-- Удаление --}}
                                    <form method="POST" action="{{ route('cart.remove', $variantId) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg border border-red-300 px-3 py-2 text-sm text-red-700 hover:bg-red-50">Удалить</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </section>

        {{-- Итого --}}
        <aside class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200 h-fit">
            <h2 class="text-lg font-semibold">Итого</h2>
            <div class="mt-4 flex items-center justify-between text-stone-600">
                <span>Товаров</span>
                <span>{{ $items->sum('quantity') }}</span>
            </div>
            <div class="mt-2 flex items-center justify-between text-xl font-bold">
                <span>Сумма</span>
                <span class="text-amber-700">{{ number_format((float) $total, 0, ',', ' ') }} ₽</span>
            </div>

            <form method="POST" action="{{ route('orders.checkout') }}" class="mt-6">
                @csrf
                <button type="submit" class="w-full rounded-lg bg-amber-600 px-4 py-3 font-semibold text-white hover:bg-amber-700">Оформить заказ</button>
            </form>
            <a href="{{ Route::has('catalog.index') ? route('catalog.index') : '#' }}" class="mt-3 block text-center text-sm text-stone-600 hover:text-amber-700">Продолжить покупки</a>
        </aside>
    </div>
@endif
@endsection
