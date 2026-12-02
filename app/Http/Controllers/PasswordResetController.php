<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PasswordResetController extends Controller
{

    public function showRequestForm(): View
    {
        return view('auth.forgot-password');
    }

    // Запрос ссылки
    public function sendResetLink(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email'],
        ], [], [
            'email' => 'email',
        ]);

        $email = $data['email'];

        // Поиск
        $user = User::query()->where('email', $email)->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => 'Пользователь с таким email не найден.',
            ]);
        }

        // Токен
        $token = Password::broker('users')->createToken($user);

        return redirect()
            ->route('password.reset.show', ['token' => $token, 'email' => $email])
            ->with('success', 'Демонстрационный режим: письмо не отправляется. Токен показан на странице сброса.')
            ->with('token', $token)
            ->with('reset_token', $token)
            ->with('reset_email', $email);
    }

    // Форма сброса
    public function showResetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'resetToken' => $token,
            'email' => (string) $request->query('email', $request->session()->get('reset_email', '')),
        ]);
    }

    // Сброс
    public function reset(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [], [
            'token' => 'токен',
            'email' => 'email',
            'password' => 'новый пароль',
        ]);

        $status = Password::broker('users')->reset(
            [
                'email' => $data['email'],
                'password' => $data['password'],
                'password_confirmation' => (string) $request->input('password_confirmation'),
                'token' => $data['token'],
            ],
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login.show')
                ->with('success', 'Пароль успешно изменён. Войдите с новым паролем.');
        }

        throw ValidationException::withMessages([
            'email' => $this->resetErrorMessage($status),
        ]);
    }

    // Текст ошибки
    private function resetErrorMessage(string $status): string
    {
        return match ($status) {
            Password::INVALID_TOKEN => 'Ссылка сброса пароля недействительна или истекла.',
            Password::INVALID_USER => 'Пользователь с таким email не найден.',
            Password::RESET_THROTTLED => 'Слишком много попыток. Попробуйте позже.',
            default => 'Не удалось сбросить пароль. Запросите новую ссылку.',
        };
    }
}
