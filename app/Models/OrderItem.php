<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Позиция заказа
class OrderItem extends Model
{
    use HasFactory;

    // Поля
    protected $fillable = [
        'order_id',
        'product_variant_id',
        'quantity',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'price' => 'decimal:2',
        ];
    }

    // Заказ
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    // Вариант
    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    // Сумма строки
    public function getLineTotalAttribute(): string
    {
        return number_format($this->quantity * (float) $this->price, 2, '.', '');
    }
}
