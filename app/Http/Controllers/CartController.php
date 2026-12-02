<?php

namespace App\Http\Controllers;

use App\Models\ProductVariant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{

    // Корзина
    public function index(Request $request): View
    {
        $cart = $this->cart($request);

        // Товары
        $variants = ProductVariant::query()
            ->with('product')
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        // Итог
        $items = collect();
        $total = 0.0;
        $validCart = [];

        foreach ($cart as $variantId => $quantity) {
            $variant = $variants->get((int) $variantId);
            $quantity = (int) $quantity;

            if (! $variant || ! $variant->product || $quantity < 1) {
                continue;
            }

            $lineTotal = round((float) $variant->product->price * $quantity, 2);

            $items->push([
                'variant' => $variant,
                'product' => $variant->product,
                'quantity' => $quantity,
                'line_total' => $lineTotal,
            ]);

            $total += $lineTotal;
            $validCart[$variant->id] = $quantity;
        }

        if (count($validCart) !== count($cart)) {
            $request->session()->put('cart', $validCart);
        }

        return view('cart.index', [
            'items' => $items,
            'total' => round($total, 2),
        ]);
    }

    // Добавление
    public function add(Request $request): RedirectResponse
    {
        // Валидация
        $data = $request->validate([
            'variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ], [], [
            'variant_id' => 'товар/размер',
            'quantity' => 'количество',
        ]);

        $variant = ProductVariant::query()->findOrFail($data['variant_id']);

        $cart = $this->cart($request);
        $currentQuantity = (int) ($cart[$variant->id] ?? 0);
        $newQuantity = $currentQuantity + (int) $data['quantity'];

        // Остаток
        $this->assertStock($variant, $newQuantity);

        $cart[$variant->id] = $newQuantity;
        $request->session()->put('cart', $cart);

        return back()->with('success', 'Товар добавлен в корзину.');
    }

    // Обновление
    public function update(Request $request, ProductVariant $variant): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ], [], [
            'quantity' => 'количество',
        ]);

        $this->assertStock($variant, (int) $data['quantity']);

        $cart = $this->cart($request);
        $cart[$variant->id] = (int) $data['quantity'];
        $request->session()->put('cart', $cart);

        return back()->with('success', 'Количество обновлено.');
    }

    // Удаление
    public function remove(Request $request, ProductVariant $variant): RedirectResponse
    {
        $cart = $this->cart($request);
        unset($cart[$variant->id]);

        $request->session()->put('cart', $cart);

        return back()->with('success', 'Товар удалён из корзины.');
    }

    // Очистка
    public function clear(Request $request): RedirectResponse
    {
        $request->session()->forget('cart');

        return back()->with('success', 'Корзина очищена.');
    }

    // Корзина из сессии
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

    // Проверка остатка
    private function assertStock(ProductVariant $variant, int $quantity): void
    {
        if ($quantity > (int) $variant->quantity) {
            throw ValidationException::withMessages([
                'quantity' => "В наличии только {$variant->quantity} шт. этого размера.",
            ]);
        }
    }
}
