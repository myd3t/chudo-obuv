<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Пользователь
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Поля
    protected $fillable = [
        'login',
        'last_name',
        'first_name',
        'patronymic',
        'phone',
        'email',
        'password',
        'role',
    ];

    // Скрытые поля
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $appends = ['full_name'];

    protected function casts(): array
    {
        return [

            'email_verified_at' => 'datetime',

            'password' => 'hashed',
        ];
    }

    // Заказы
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // Роль: админ
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Роль: менеджер
    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    // Права на заказы
    public function canManageOrders(): bool
    {
        return $this->isAdmin() || $this->isManager();
    }

    // Полное имя
    protected function fullName(): Attribute
    {
        return Attribute::get(fn (): string => trim(implode(' ', array_filter([
            $this->last_name,
            $this->first_name,
            $this->patronymic,
        ]))));
    }

    public function getFullNameAttribute(): string
    {
        return $this->full_name;
    }
}
