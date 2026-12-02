<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{

    public function showLogin(): View
    {
        return view('auth.login');
    }

    // Вход
    public function login(Request $request): RedirectResponse
    {
        // Валидация
        $credentials = $request->validate([
            'identity' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ], [], [
            'identity' => 'логин, телефон или email',
        ]);

        $identity = trim($credentials['identity']);

        // Поиск пользователя
        $user = User::query()
            ->where('login', $identity)
            ->orWhere('phone', $identity)
            ->orWhere('email', $identity)
            ->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'identity' => 'Неверный логин, телефон/email или пароль.',
            ]);
        }

        $field = match (true) {
            $user->email === $identity => 'email',
            $user->phone === $identity => 'phone',
            default => 'login',
        };

        // Проверка пароля
        if (! Auth::attempt(
            [$field => $identity, 'password' => $credentials['password']],
            $request->boolean('remember')
        )) {
            throw ValidationException::withMessages([
                'identity' => 'Неверный логин, телефон/email или пароль.',
            ]);
        }

        // Новая сессия
        $request->session()->regenerate();

        return redirect()
            ->intended(route('catalog.index'))
            ->with('success', 'Вы вошли в аккаунт.');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    // Регистрация
    public function register(Request $request): RedirectResponse
    {
        // Валидация
        $data = $request->validate([
            'login' => ['required', 'string', 'max:50', 'unique:users,login'],
            'last_name' => ['required', 'string', 'max:100'],
            'first_name' => ['required', 'string', 'max:100'],
            'patronymic' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30', 'unique:users,phone'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [], [
            'login' => 'логин',
            'last_name' => 'фамилия',
            'first_name' => 'имя',
            'patronymic' => 'отчество',
            'phone' => 'телефон',
            'email' => 'email',
            'password' => 'пароль',
        ]);

        // Роль
        $data['role'] = 'user';

        $user = User::create($data);

        // Автовход
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('catalog.index')
            ->with('success', 'Регистрация завершена. Добро пожаловать!');
    }

    // Выход
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        // Очистка сессии
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Вы вышли из аккаунта.');
    }
}
