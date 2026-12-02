<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

// Заказы
class OrderController extends Controller
{
    // Статусы
    private const STATUSES = [
        'new' => 'Новый',
        'processing' => 'В обработке',
        'ready' => 'Готов',
        'completed' => 'Завершён',
        'cancelled' => 'Отменён',
    ];

    // Список
    public function index(Request $request): View
    {
        $user = $request->user();

        // Связи
        $query = Order::query()
            ->with(['items.variant.product'])
            ->withCount('items')
            ->latest('order_date');

        // Доступ
        if (! $user->canManageOrders()) {
            $query->where('user_id', $user->id);
        }

        return view('orders.index', [
            'orders' => $query->get(),
            'statuses' => self::STATUSES,
        ]);
    }

    // Просмотр
    public function show(Request $request, Order $order): View
    {
        $user = $request->user();

        // Доступ
        abort_unless(
            $order->user_id === $user->id || $user->canManageOrders(),
            403
        );

        // Связи
        $order->load(['user', 'items.variant.product']);

        return view('orders.show', [
            'order' => $order,
            'statuses' => self::STATUSES,
        ]);
    }

    // Форма
    public function create(Request $request): View
    {
        // Роль: менеджер
        $this->authorizeManager($request);

        return view('orders.form', [
            'order' => $this->emptyOrder(),
            'products' => $this->formProducts(onlyAvailable: true),
            'users' => $this->formUsers(),
            'statuses' => self::STATUSES,
        ]);
    }

    // Создание
    public function store(Request $request): RedirectResponse
    {
        // Роль: менеджер
        $this->authorizeManager($request);

        $this->normalizeItemsInput($request);

        // Валидация
        $data = $request->validate([
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'last_name' => ['required', 'string', 'max:100'],
            'first_name' => ['required', 'string', 'max:100'],
            'patronymic' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(self::STATUSES))],
            'items' => ['required', 'array', 'min:1'],
            'items.*.variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ], [
            'items.required' => 'Добавьте хотя бы один товар.',
            'items.*.variant_id.required' => 'Выберите товар и размер.',
            'items.*.variant_id.exists' => 'Выбранный товар/размер не найден.',
            'items.*.quantity.required' => 'Укажите количество.',
            'items.*.quantity.min' => 'Количество должно быть больше нуля.',
        ], [
            'user_id' => 'клиент',
            'last_name' => 'фамилия',
            'first_name' => 'имя',
            'patronymic' => 'отчество',
            'status' => 'статус',
        ]);

        // Транзакция
        $order = DB::transaction(function () use ($data): Order {
            $order = new Order();
            $order->user_id = $data['user_id'];
            $order->last_name = $data['last_name'];
            $order->first_name = $data['first_name'];
            $order->patronymic = $data['patronymic'] ?? null;
            $order->order_date = now();
            $order->status = $data['status'] ?? 'new';
            $order->total = 0;
            $order->save();

            $this->replaceItems($order, $data['items']);

            // Остатки
            $this->applyStock($order, -1);
            $order->recalculateTotal();

            return $order->refresh();
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Заказ создан.');
    }

    // Редактирование
    public function edit(Request $request, Order $order): View
    {
        // Роль: админ
        $this->authorizeAdmin($request);

        $order->load(['items.variant.product']);

        return view('orders.form', [
            'order' => $order,
            'products' => $this->formProducts(onlyAvailable: false),
            'users' => $this->formUsers(),
            'statuses' => self::STATUSES,
        ]);
    }

    // Обновление
    public function update(Request $request, Order $order): RedirectResponse
    {
        // Роль: админ
        $this->authorizeAdmin($request);
        $this->normalizeItemsInput($request);

        $data = $request->validate([
            'user_id' => ['sometimes', 'required', 'integer', 'exists:users,id'],
            'last_name' => ['required', 'string', 'max:100'],
            'first_name' => ['required', 'string', 'max:100'],
            'patronymic' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(array_keys(self::STATUSES))],
            'items' => ['required', 'array', 'min:1'],
            'items.*.variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ], [
            'items.required' => 'Добавьте хотя бы один товар.',
            'items.*.variant_id.required' => 'Выберите товар и размер.',
            'items.*.variant_id.exists' => 'Выбранный товар/размер не найден.',
            'items.*.quantity.required' => 'Укажите количество.',
            'items.*.quantity.min' => 'Количество должно быть больше нуля.',
        ], [
            'user_id' => 'клиент',
            'last_name' => 'фамилия',
            'first_name' => 'имя',
            'patronymic' => 'отчество',
            'status' => 'статус',
        ]);

        // Транзакция
        DB::transaction(function () use ($order, $data): void {
            $order->user_id = $data['user_id'] ?? $order->user_id;
            $order->last_name = $data['last_name'];
            $order->first_name = $data['first_name'];
            $order->patronymic = $data['patronymic'] ?? null;
            $order->status = $data['status'];
            $order->save();

            // Возврат остатков
            $this->applyStock($order, 1);
            $this->replaceItems($order, $data['items']);
            $this->applyStock($order, -1);
            $order->recalculateTotal();
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Заказ обновлён.');
    }

    // Удаление
    public function destroy(Request $request, Order $order): RedirectResponse
    {
        // Роль: менеджер
        $this->authorizeManager($request);

        // Транзакция
        DB::transaction(function () use ($order): void {
            $this->applyStock($order, 1);
            $order->items()->delete();
            $order->delete();
        });

        return redirect()
            ->route('orders.index')
            ->with('success', 'Заказ удалён.');
    }

    // Статус
    public function status(Request $request, Order $order): RedirectResponse
    {
        // Роль: менеджер
        $this->authorizeManager($request);

        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(self::STATUSES))],
        ], [], [
            'status' => 'статус',
        ]);

        $order->status = $data['status'];
        $order->save();

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Статус заказа обновлён.');
    }

    // Оформление
    public function checkout(Request $request): RedirectResponse
    {
        $user = $request->user();
        $cart = $this->cart($request);

        if ($cart === []) {
            return redirect()
                ->route('cart.index')
                ->withErrors(['cart' => 'Корзина пуста.']);
        }

        // Транзакция
        $order = DB::transaction(function () use ($cart, $user): Order {
            // Блокировка строк
            $variants = ProductVariant::query()
                ->with('product')
                ->whereIn('id', array_keys($cart))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $prepared = [];

            foreach ($cart as $variantId => $quantity) {
                $variant = $variants->get((int) $variantId);
                $quantity = (int) $quantity;

                // Товар удалён
                if (! $variant || ! $variant->product) {
                    throw ValidationException::withMessages([
                        'cart' => 'Некоторые товары из корзины больше недоступны. Обновите корзину.',
                    ]);
                }

                // Остаток
                if ($quantity > (int) $variant->quantity) {
                    $name = $variant->product->name;
                    $size = $variant->size;

                    throw ValidationException::withMessages([
                        'cart' => "Недостаточно товара «{$name}» (размер {$size}). В наличии {$variant->quantity} шт.",
                    ]);
                }

                $prepared[] = [$variant, $quantity];
            }

            $order = new Order();
            $order->user_id = $user->id;
            $order->last_name = $user->last_name;
            $order->first_name = $user->first_name;
            $order->patronymic = $user->patronymic;
            $order->order_date = now();
            $order->status = 'new';
            $order->total = 0;
            $order->save();

            foreach ($prepared as [$variant, $quantity]) {
                $item = $order->items()->make();
                $item->product_variant_id = $variant->id;
                $item->quantity = $quantity;
                // Цена в заказе
                $item->price = $variant->product->price;
                $item->save();

                // Списание
                $variant->decrement('quantity', $quantity);
            }

            $order->recalculateTotal();

            return $order->refresh();
        });

        // Очистка корзины
        $request->session()->forget('cart');

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Заказ оформлен.');
    }

    // Позиции
    private function replaceItems(Order $order, array $rows): void
    {
        // Объединение
        $quantities = [];

        foreach ($rows as $row) {
            $variantId = (int) ($row['variant_id'] ?? 0);
            $quantity = (int) ($row['quantity'] ?? 0);

            if ($variantId < 1 || $quantity < 1) {
                continue;
            }

            $quantities[$variantId] = ($quantities[$variantId] ?? 0) + $quantity;
        }

        if ($quantities === []) {
            throw ValidationException::withMessages([
                'items' => 'Добавьте хотя бы один товар.',
            ]);
        }

        $variants = ProductVariant::query()
            ->with('product')
            ->whereIn('id', array_keys($quantities))
            ->get()
            ->keyBy('id');

        foreach (array_keys($quantities) as $variantId) {
            $variant = $variants->get($variantId);

            if (! $variant || ! $variant->product) {
                throw ValidationException::withMessages([
                    'items' => 'Один из выбранных товаров больше недоступен.',
                ]);
            }
        }

        // Замена
        $order->items()->delete();

        foreach ($quantities as $variantId => $quantity) {
            $variant = $variants->get($variantId);

            $item = $order->items()->make();
            $item->product_variant_id = $variant->id;
            $item->quantity = $quantity;
            $item->price = $variant->product->price;
            $item->save();
        }
    }

    // Формат позиций
    private function normalizeItemsInput(Request $request): void
    {
        $items = $request->input('items');

        if (! is_array($items)) {
            return;
        }

        $rows = [];

        foreach ($items as $key => $item) {
            if (is_array($item)) {
                $variantId = $item['variant_id'] ?? null;
                $quantity = $item['quantity'] ?? null;

                if (($variantId === null || $variantId === '') && ($quantity === null || $quantity === '')) {
                    continue;
                }

                if ((int) $quantity < 1) {
                    continue;
                }

                $rows[] = $item;

                continue;
            }

            if (ctype_digit((string) $key) && (int) $item > 0) {
                $rows[] = [
                    'variant_id' => $key,
                    'quantity' => $item,
                ];
            }
        }

        $request->merge(['items' => array_values($rows)]);
    }

    // Товары формы
    private function formProducts(bool $onlyAvailable): \Illuminate\Database\Eloquent\Collection
    {
        return Product::query()
            ->with([
                'category',
                'variants' => function ($query) use ($onlyAvailable): void {
                    // В наличии
                    if ($onlyAvailable) {
                        $query->available();
                    }

                    $query->orderBy('size');
                },
            ])
            ->orderBy('name')
            ->get();
    }

    // Клиенты
    private function formUsers(): \Illuminate\Database\Eloquent\Collection
    {
        return User::query()
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();
    }

    // Пустой заказ
    private function emptyOrder(): Order
    {
        $order = new Order();
        $order->order_date = now();
        $order->status = 'new';
        $order->total = 0;

        return $order;
    }

    // Корзина
    private function cart(Request $request): array
    {
        $cart = $request->session()->get('cart', []);

        if (! is_array($cart)) {
            return [];
        }

        $normalised = [];

        foreach ($cart as $variantId => $quantity) {
            $variantId = (int) $variantId;
            $quantity = (int) $quantity;

            if ($variantId > 0 && $quantity > 0) {
                $normalised[$variantId] = $quantity;
            }
        }

        return $normalised;
    }

    // Остатки
    private function applyStock(Order $order, int $direction): void
    {
        $items = $order->items()->with('variant')->get();

        foreach ($items as $item) {
            $variant = $item->variant;
            $quantity = (int) $item->quantity;

            if (! $variant || $quantity < 1) {
                continue;
            }

            if ($direction > 0) {
                // Возврат
                $variant->increment('quantity', $quantity);
            } else {
                // Списание
                $variant->decrement('quantity', $quantity);
            }
        }
    }

    // Роль: менеджер
    private function authorizeManager(Request $request): void
    {
        if (! $request->user()?->canManageOrders()) {
            abort(403);
        }
    }

    // Роль: админ
    private function authorizeAdmin(Request $request): void
    {
        if (! $request->user()?->isAdmin()) {
            abort(403);
        }
    }
}
