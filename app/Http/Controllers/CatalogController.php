<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class CatalogController extends Controller
{

    // Главная
    public function home(): View
    {
        $products = Product::query()
            ->with(['category', 'variants'])

            ->whereHas('variants', fn (Builder $query) => $query->available())
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $categories = Category::query()->orderBy('name')->get();

        return view('home', compact('products', 'categories'));
    }

    // Каталог
    public function index(Request $request): View
    {
        $query = Product::query()->with(['category', 'variants']);

        // Гость
        if (! $request->user()) {
            $products = $query->orderBy('name')->paginate(12)->withQueryString();

            return view('catalog.index', [
                'products' => $products,
                'categories' => collect(),
                'filters' => [],
            ]);
        }

        // Фильтры
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'category' => trim((string) $request->query('category', '')),
            'size' => trim((string) $request->query('size', '')),
            'sort' => (string) $request->query('sort', ''),
        ];

        // Поиск
        if ($filters['q'] !== '') {
            $search = $filters['q'];

            $query->where(function (Builder $builder) use ($search): void {
                $builder->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('composition', 'like', "%{$search}%")
                    ->orWhere('production', 'like', "%{$search}%")
                    ->orWhere('subcategory', 'like', "%{$search}%");
            });
        }

        // Категория
        if ($filters['category'] !== '') {
            $category = $filters['category'];

            if (ctype_digit($category)) {
                $query->where('category_id', (int) $category);
            } else {
                $query->whereHas('category', fn (Builder $builder) => $builder->where('name', $category));
            }
        }

        // Размер
        if ($filters['size'] !== '') {
            $size = $filters['size'];

            $query->whereHas('variants', function (Builder $builder) use ($size): void {
                $builder->available()->where('size', $size);
            });
        }

        // Сортировка
        match ($filters['sort']) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            default => $query->orderBy('name'),
        };

        // Пагинация
        $products = $query->paginate(12)->withQueryString();

        return view('catalog.index', [
            'products' => $products,
            'categories' => Category::query()->orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }
}
