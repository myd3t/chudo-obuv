@extends('layouts.app')

@section('title', 'Главная — Чудо Обувь')

@section('content')
{{-- Баннер --}}
<section class="overflow-hidden rounded-3xl bg-gradient-to-br from-amber-100 via-white to-stone-100 shadow-sm">
    <div class="grid gap-8 px-6 py-12 md:grid-cols-2 md:px-10 md:py-16">
        <div>
            <p class="mb-3 inline-flex rounded-full bg-amber-200 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-amber-900">Магазин обуви</p>
            <h1 class="text-4xl font-bold leading-tight text-stone-900 md:text-5xl">Комфортная обувь для каждого дня</h1>
            <p class="mt-4 max-w-xl text-stone-600">«Чудо Обувь» — это удобные модели для города, работы и отдыха. Подберите пару по размеру, стилю и сезону в нашем каталоге.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ Route::has('catalog.index') ? route('catalog.index') : url('/catalog') }}" class="rounded-lg bg-amber-600 px-6 py-3 font-semibold text-white hover:bg-amber-700">Перейти в каталог</a>

                {{-- Гость --}}
                @guest
                    <a href="{{ Route::has('register') ? route('register') : '#' }}" class="rounded-lg border border-stone-300 px-6 py-3 font-semibold text-stone-700 hover:bg-white">Создать аккаунт</a>
                @endguest
            </div>
        </div>
        {{-- Преимущества --}}
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-stone-200">
            <h2 class="text-lg font-semibold">Почему выбирают нас</h2>
            <ul class="mt-4 space-y-3 text-stone-600">
                <li class="flex gap-3"><span class="mt-1 h-2 w-2 rounded-full bg-amber-500"></span><span>Понятный каталог с размерами и наличием.</span></li>
                <li class="flex gap-3"><span class="mt-1 h-2 w-2 rounded-full bg-amber-500"></span><span>Быстрое оформление заказа для зарегистрированных клиентов.</span></li>
                <li class="flex gap-3"><span class="mt-1 h-2 w-2 rounded-full bg-amber-500"></span><span>Удобный личный кабинет и история заказов.</span></li>
            </ul>
        </div>
    </div>
</section>
@endsection
