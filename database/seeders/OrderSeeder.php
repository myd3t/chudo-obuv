<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    // Демо-заказ
    public function run(): void
    {
        // Клиент
        $user = User::where('email', 'user@example.com')->firstOrFail();

        $order = Order::firstOrCreate(
            [
                'user_id' => $user->id,
                'last_name' => $user->last_name,
                'first_name' => $user->first_name,
                'patronymic' => $user->patronymic,
                'status' => 'new',
            ],
            [
                'order_date' => now(),
                'total' => 0,
            ]
        );

        $wasCreated = $order->wasRecentlyCreated;

        $products = Product::with('variants')
            ->whereIn('name', ['Nike Air Force 1', 'Reebok Club C'])
            ->get()
            ->keyBy('name');

        $items = [
            [
                'variant' => $products['Nike Air Force 1']->variants->firstWhere('size', '41'),
                'quantity' => 1,
                'price' => $products['Nike Air Force 1']->price,
            ],
            [
                'variant' => $products['Reebok Club C']->variants->firstWhere('size', '42'),
                'quantity' => 2,
                'price' => $products['Reebok Club C']->price,
            ],
        ];

        // Позиции
        foreach ($items as $item) {
            if (! $item['variant']) {
                continue;
            }

            OrderItem::firstOrCreate(
                [
                    'order_id' => $order->id,
                    'product_variant_id' => $item['variant']->id,
                ],
                [
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]
            );

            // Остатки
            if ($wasCreated) {
                $item['variant']->decrement('quantity', $item['quantity']);
            }
        }

        // Сумма
        $order->recalculateTotal();
    }
}
