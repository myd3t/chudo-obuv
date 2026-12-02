<?php

namespace App\Providers;

use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        // Редирект входа
        Authenticate::redirectUsing(fn () => route('login.show'));

        // Счётчик корзины
        View::composer('*', function ($view): void {
            $cart = session()->get('cart', []);

            $view->with(
                'cartCount',
                is_array($cart) ? array_sum(array_map('intval', $cart)) : 0
            );
        });
    }
}
