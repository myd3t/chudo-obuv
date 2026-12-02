<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Категория
class Category extends Model
{
    use HasFactory;

    // Поля
    protected $fillable = [
        'name',
    ];

    // Товары
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
