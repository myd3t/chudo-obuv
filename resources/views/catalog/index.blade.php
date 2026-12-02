@extends('layouts.app')

@section('title', 'Каталог — Чудо Обувь')

@section('content')

@php
    $filters = $filters ?? [];
    $q = $filters['q'] ?? request('q', '');
    $category = $filters['category'] ?? request('category', '');
    $size = $filters['size'] ?? request('size', '');
    $sort = $filters['sort'] ?? request('sort', '');
    $products = $products ?? collect();
    $categories = $categories ?? collect();
@endphp

<div class="mb-8 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
    <div>
        <h1 class="text-3xl font-bold">Каталог обуви</h1>
        <p class="mt-2 text-stone-600">Выберите подходящую модель и размер.</p>
    </div>
</div>

{{-- Фильтры --}}
@auth
    <form method="GET" action="{{ route('catalog.index') }}" class="mb-8 grid gap-4 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-stone-200 md:grid-cols-5">
        <div class="md:col-span-2">
            <label for="q" class="mb-1 block text-sm font-medium text-stone-700">Поиск</label>

            <input id="q" name="q" type="text" value="{{ old('q', $q) }}" placeholder="Название, описание..." class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
        </div>
        <div>
            <label for="category" class="mb-1 block text-sm font-medium text-stone-700">Категория</label>
            <select id="category" name="category" class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                <option value="">Все категории</option>

                @foreach ($categories as $cat)
                    @php
                        $catId = is_object($cat) ? ($cat->id ?? '') : $cat;
                        $catName = is_object($cat) ? ($cat->name ?? $cat->title ?? $catId) : $cat;
                    @endphp

                    <option value="{{ $catId }}" @selected((string) old('category', $category) === (string) $catId)>{{ $catName }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="size" class="mb-1 block text-sm font-medium text-stone-700">Размер</label>
            <select id="size" name="size" class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                <option value="">Любой</option>
                @foreach (['35','36','37','38','39','40','41','42','43','44','45'] as $s)
                    <option value="{{ $s }}" @selected((string) old('size', $size) === (string) $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="sort" class="mb-1 block text-sm font-medium text-stone-700">Сортировка</label>
            <select id="sort" name="sort" class="w-full rounded-lg border-stone-300 shadow-sm focus:border-amber-500 focus:ring-amber-500">
                <option value="">По умолчанию</option>
                <option value="price_asc" @selected(old('sort', $sort) === 'price_asc')>Цена: по возрастанию</option>
                <option value="price_desc" @selected(old('sort', $sort) === 'price_desc')>Цена: по убыванию</option>
                <option value="name" @selected(old('sort', $sort) === 'name')>По названию</option>
            </select>
        </div>
        <div class="md:col-span-5 flex gap-3">
            <button type="submit" class="rounded-lg bg-amber-600 px-5 py-2.5 font-medium text-white hover:bg-amber-700">Применить</button>
            <a href="{{ route('catalog.index') }}" class="rounded-lg border border-stone-300 px-5 py-2.5 font-medium text-stone-700 hover:bg-stone-50">Сбросить</a>
        </div>
    </form>
@else
    <div class="mb-8 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-amber-900">
        Фильтры по категории, размеру и сортировке доступны после <a href="{{ Route::has('login') ? route('login') : '#' }}" class="font-semibold underline">входа в аккаунт</a>.
    </div>
@endauth

{{-- Товары --}}
<div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
    @forelse ($products as $product)
        @php
            $image = $product->image ?? $product->image_url ?? null;
            $name = $product->name ?? 'Товар';
            $catName = data_get($product, 'category.name', data_get($product, 'category', 'Без категории'));
            $production = $product->production ?? $product->subcategory ?? $product->brand ?? null;
            $composition = $product->composition ?? $product->description ?? '';
            $price = $product->price ?? 0;
            $variants = collect($product->variants ?? []);
        @endphp
        <article class="flex h-full flex-col overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200">
            <div class="aspect-[4/3] bg-stone-100">
                @if ($image)
                    <img src="{{ asset($image) }}" alt="{{ $name }}" class="h-full w-full object-cover">
                @else
                    <div class="flex h-full items-center justify-center text-sm text-stone-400">Нет изображения</div>
                @endif
            </div>
            <div class="flex flex-1 flex-col p-5">
                <div class="text-xs uppercase tracking-wide text-stone-500">{{ $catName }}</div>
                <h2 class="mt-1 text-xl font-semibold text-stone-900">{{ $name }}</h2>
                @if ($production)
                    <p class="mt-1 text-sm text-stone-600">Производство/тип: {{ $production }}</p>
                @endif
                @if ($composition)
                    <p class="mt-2 text-sm text-stone-600">{{ \Illuminate\Support\Str::limit(strip_tags((string) $composition), 120) }}</p>
                @endif
                <div class="mt-4 text-2xl font-bold text-amber-700">{{ number_format((float) $price, 0, ',', ' ') }} ₽</div>

                <div class="mt-4">
                    {{-- Размеры --}}
                    <p class="text-sm font-medium text-stone-700">Доступные размеры:</p>
                    <div class="mt-2 flex flex-wrap gap-2">

                        @forelse ($variants as $variant)
                            @php $stock = (int) ($variant->stock ?? $variant->quantity ?? 0); @endphp
                            <span class="rounded-full px-3 py-1 text-xs {{ $stock > 0 ? 'bg-green-100 text-green-800' : 'bg-stone-100 text-stone-500' }}">
                                {{ $variant->size ?? '-' }} @if($stock > 0) · {{ $stock }} шт. @else · нет @endif
                            </span>
                        @empty
                            <span class="text-sm text-stone-500">Варианты не указаны</span>
                        @endforelse
                    </div>
                </div>

                <div class="mt-5 pt-4 border-t border-stone-100">
                    @auth
                        @php $availableVariants = $variants->filter(fn($v) => (int) ($v->stock ?? $v->quantity ?? 0) > 0)->values(); @endphp
                        @if ($availableVariants->isNotEmpty())
                            {{-- Корзина --}}
                            <form method="POST" action="{{ route('cart.add') }}" class="flex flex-col gap-3 sm:flex-row">
                                @csrf
                                <select name="variant_id" class="w-full rounded-lg border-stone-300 text-sm shadow-sm focus:border-amber-500 focus:ring-amber-500" required>
                                    <option value="">Выберите размер</option>
                                    @foreach ($availableVariants as $variant)
                                        <option value="{{ $variant->id }}">{{ $variant->size ?? '-' }} ({{ (int) ($variant->stock ?? $variant->quantity ?? 0) }} шт.)</option>
                                    @endforeach
                                </select>
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="rounded-lg bg-stone-900 px-4 py-2 text-sm font-medium text-white hover:bg-stone-700">В корзину</button>
                            </form>
                        @else
                            <div class="text-sm text-stone-500">Нет в наличии</div>
                        @endif
                    @else
                        <a href="{{ Route::has('login') ? route('login') : '#' }}" class="inline-flex rounded-lg border border-amber-600 px-4 py-2 text-sm font-medium text-amber-700 hover:bg-amber-50">Войдите, чтобы добавить в корзину</a>
                    @endauth
                </div>
            </div>
        </article>
    @empty
        <div class="col-span-full rounded-2xl bg-white p-8 text-center text-stone-500 ring-1 ring-stone-200">Товары не найдены.</div>
    @endforelse
</div>
@endsection
