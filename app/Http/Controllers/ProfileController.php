<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProfileController extends Controller
{

    // Профиль
    public function show(Request $request): View
    {
        $user = $request->user();

        // Заказы
        $orders = $user->orders()
            ->with(['items.variant.product'])
            ->latest('order_date')
            ->get();

        return view('profile.show', compact('user', 'orders'));
    }

    // Обновление
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Валидация
        $data = $request->validate([
            'login' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'login')->ignore($user->id),
            ],
            'last_name' => ['required', 'string', 'max:100'],
            'first_name' => ['required', 'string', 'max:100'],
            'patronymic' => ['nullable', 'string', 'max:100'],
            'phone' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('users', 'phone')->ignore($user->id),
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ], [], [
            'login' => 'логин',
            'last_name' => 'фамилия',
            'first_name' => 'имя',
            'patronymic' => 'отчество',
            'phone' => 'телефон',
            'email' => 'email',
        ]);

        $user->update($data);

        return redirect()
            ->route('profile.show')
            ->with('success', 'Профиль обновлён.');
    }

    // Смена пароля
    public function showPassword(): View
    {
        return view('profile.password');
    }

    // Новый пароль
    public function updatePassword(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [], [
            'current_password' => 'текущий пароль',
            'password' => 'новый пароль',
        ]);

        $user = $request->user();

        // Проверка пароля
        if (! Hash::check((string) $request->input('current_password'), $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'Текущий пароль указан неверно.',
            ]);
        }

        $user->update(['password' => (string) $request->input('password')]);

        return redirect()
            ->route('profile.show')
            ->with('success', 'Пароль изменён.');
    }
}
