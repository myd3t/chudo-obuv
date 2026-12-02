<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    // Товары
    public function run(): void
    {
        // Категории
        $categories = Category::query()
            ->whereIn('name', ['Кроссовки', 'Ботинки', 'Лоферы', 'Зимняя обувь'])
            ->pluck('id', 'name');

        $products = [
            [
                'category_id' => $categories['Кроссовки'],
                'subcategory' => 'Повседневные',
                'production' => 'США / Вьетнам',
                'name' => 'Nike Air Force 1',
                'image' => 'images/products/nike-air-force-1.svg',
                'composition' => 'Натуральная кожа, резина',
                'description' => 'Классические кроссовки для повседневной носки с прочной подошвой и удобной посадкой.',
                'size_range' => '36-45',
                'price' => 7990.00,
            ],
            [
                'category_id' => $categories['Кроссовки'],
                'subcategory' => 'Беговые',
                'production' => 'Германия / Индонезия',
                'name' => 'Adidas Ultraboost',
                'image' => 'images/products/adidas-ultraboost.svg',
                'composition' => 'Текстиль, резина',
                'description' => 'Лёгкие кроссовки для бега и прогулок с амортизирующей подошвой.',
                'size_range' => '36-45',
                'price' => 11990.00,
            ],
            [
                'category_id' => $categories['Ботинки'],
                'subcategory' => 'Классические',
                'production' => 'США / Доминикана',
                'name' => 'Timberland 6-Inch',
                'image' => 'images/products/timberland-6-inch.svg',
                'composition' => 'Натуральная кожа, резина',
                'description' => 'Прочные ботинки из водоотталкивающей кожи, подходят для города и прохладной погоды.',
                'size_range' => '36-45',
                'price' => 12990.00,
            ],
            [
                'category_id' => $categories['Лоферы'],
                'subcategory' => 'Офисные',
                'production' => 'Дания / Португалия',
                'name' => 'Ecco Loafers',
                'image' => 'images/products/ecco-loafers.svg',
                'composition' => 'Натуральная кожа, текстиль',
                'description' => 'Элегантные кожаные лоферы для офиса и деловых встреч.',
                'size_range' => '36-45',
                'price' => 9990.00,
            ],
            [
                'category_id' => $categories['Зимняя обувь'],
                'subcategory' => 'Тёплые сапоги',
                'production' => 'Канада / Вьетнам',
                'name' => 'Columbia Snow Boots',
                'image' => 'images/products/columbia-snow-boots.svg',
                'composition' => 'Натуральная кожа, мембрана, резина',
                'description' => 'Тёплые зимние сапоги с защитой от влаги и надёжной подошвой для снега.',
                'size_range' => '36-45',
                'price' => 14990.00,
            ],
            [
                'category_id' => $categories['Зимняя обувь'],
                'subcategory' => 'Утеплённые сапоги',
                'production' => 'Канада / Китай',
                'name' => 'Sorel Caribou',
                'image' => 'images/products/sorel-caribou.svg',
                'composition' => 'Натуральная кожа, шерсть, резина',
                'description' => 'Зимние сапоги с утеплителем, рассчитанные на сильные морозы и снежную погоду.',
                'size_range' => '36-45',
                'price' => 17990.00,
            ],
            [
                'category_id' => $categories['Кроссовки'],
                'subcategory' => 'Повседневные',
                'production' => 'Великобритания / Вьетнам',
                'name' => 'Reebok Club C',
                'image' => 'images/products/reebok-club-c.svg',
                'composition' => 'Натуральная кожа, текстиль',
                'description' => 'Обувь на каждый день',
                'size_range' => '36-45',
                'price' => 7990.00,
            ],
        ];

        // Обновление товаров
        foreach ($products as $index => $productData) {
            $product = Product::updateOrCreate(
                ['name' => $productData['name']],
                $productData
            );

            // Размеры
            foreach (range(36, 45) as $size) {
                $quantity = $this->quantityFor($index, $size);

                ProductVariant::firstOrCreate(
                    [
                        'product_id' => $product->id,
                        'size' => (string) $size,
                    ],
                    ['quantity' => $quantity]
                );
            }
        }
    }

    private function quantityFor(int $productIndex, int $size): int
    {
        $base = ($productIndex * 3 + $size) % 12;

        if ($size === 36 || ($productIndex % 3 === 0 && $size === 45)) {
            return 0;
        }

        return max(2, $base);
    }
}
