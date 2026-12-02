<?php


use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Каталог
Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');

// Алиасы
Route::redirect('/go/catalog', '/catalog')->name('catalog');

// Вход
Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login.show');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register.show');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::redirect('/go/login', '/login')->name('login');
    Route::redirect('/go/register', '/register')->name('register');
    Route::redirect('/go/forgot-password', '/forgot-password')->name('password.request');

    Route::get('/forgot-password', [PasswordResetController::class, 'showRequestForm'])->name('password.request.show');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.request.store');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset.show');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.reset.store');
});

// Выход
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Корзина
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');

Route::patch('/cart/{variant}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{variant}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');

// Профиль
Route::middleware('auth')->group(function (): void {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/password', [ProfileController::class, 'showPassword'])->name('password.show');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('password.update');

    Route::redirect('/go/profile/password', '/profile/password')->name('profile.password');
});

// Заказы
Route::middleware('auth')->group(function (): void {
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/orders/checkout', [OrderController::class, 'checkout'])->name('orders.checkout');

    // Роли: менеджер
    Route::get('/orders/create', [OrderController::class, 'create'])
        ->middleware('manager')
        ->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])
        ->middleware('manager')
        ->name('orders.store');

    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    // Роли: админ
    Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])
        ->middleware('admin')
        ->name('orders.edit');
    Route::put('/orders/{order}', [OrderController::class, 'update'])
        ->middleware('admin')
        ->name('orders.update');

    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])
        ->middleware('manager')
        ->name('orders.destroy');
    Route::patch('/orders/{order}/status', [OrderController::class, 'status'])
        ->middleware('manager')
        ->name('orders.status');
});
