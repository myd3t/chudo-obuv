<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Вариант товара
class ProductVariant extends Model
{
    use HasFactory;

    // Поля
    protected $fillable = [
        'product_id',
        'size',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
        ];
    }

    // Товар
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Позиции заказов
    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // В наличии
    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('quantity', '>', 0);
    }
}
