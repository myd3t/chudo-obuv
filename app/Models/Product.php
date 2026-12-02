<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

// Товар
class Product extends Model
{
    use HasFactory;

    // Поля
    protected $fillable = [
        'category_id',
        'subcategory',
        'production',
        'name',
        'image',
        'composition',
        'description',
        'size_range',
        'price',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
        ];
    }

    // Категория
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Размеры
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class);
    }

    // Позиции заказов
    public function orderItems(): HasManyThrough
    {
        return $this->hasManyThrough(OrderItem::class, ProductVariant::class);
    }
}
