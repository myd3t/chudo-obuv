<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Заказ
class Order extends Model
{
    use HasFactory;

    // Поля
    protected $fillable = [
        'user_id',
        'order_date',
        'last_name',
        'first_name',
        'patronymic',
        'total',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'order_date' => 'datetime',
            'total' => 'decimal:2',
        ];
    }

    // Клиент
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Позиции
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // Варианты
    public function variants(): BelongsToMany
    {
        return $this->belongsToMany(ProductVariant::class, 'order_items')
            ->withPivot(['quantity', 'price'])
            ->withTimestamps();
    }

    // Сумма заказа
    public function recalculateTotal(): void
    {
        $total = $this->items()
            ->selectRaw('COALESCE(SUM(quantity * price), 0) as total')
            ->value('total');

        $this->total = $total ?? 0;
        $this->save();
    }
}
