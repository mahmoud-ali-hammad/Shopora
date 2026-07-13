<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class Cart
{
    private const SESSION_KEY = 'cart';

    /**
     * @return array<int, int> product_id => quantity
     */
    public function raw(): array
    {
        return Session::get(self::SESSION_KEY, []);
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function quantityFor(int $productId): int
    {
        return (int) ($this->raw()[$productId] ?? 0);
    }

    public function add(Product $product, int $quantity = 1): void
    {
        $quantity = max(1, $quantity);
        $items = $this->raw();
        $newQuantity = ($items[$product->id] ?? 0) + $quantity;

        if ($newQuantity > $product->quantity) {
            throw new \InvalidArgumentException(
                "Only {$product->quantity} of \"{$product->name}\" available in stock."
            );
        }

        $items[$product->id] = $newQuantity;
        Session::put(self::SESSION_KEY, $items);
    }

    public function update(Product $product, int $quantity): void
    {
        $items = $this->raw();

        if ($quantity <= 0) {
            unset($items[$product->id]);
            Session::put(self::SESSION_KEY, $items);

            return;
        }

        if ($quantity > $product->quantity) {
            throw new \InvalidArgumentException(
                "Only {$product->quantity} of \"{$product->name}\" available in stock."
            );
        }

        $items[$product->id] = $quantity;
        Session::put(self::SESSION_KEY, $items);
    }

    public function remove(Product $product): void
    {
        $items = $this->raw();
        unset($items[$product->id]);
        Session::put(self::SESSION_KEY, $items);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    /**
     * @return Collection<int, object{product: Product, quantity: int, line_total: float}>
     */
    public function items(): Collection
    {
        $raw = $this->raw();

        if ($raw === []) {
            return collect();
        }

        $products = Product::with('category')
            ->whereIn('id', array_keys($raw))
            ->get()
            ->keyBy('id');

        return collect($raw)
            ->map(function (int $quantity, int $productId) use ($products) {
                $product = $products->get($productId);

                if (! $product) {
                    return null;
                }

                return (object) [
                    'product' => $product,
                    'quantity' => $quantity,
                    'line_total' => (float) $product->price * $quantity,
                ];
            })
            ->filter()
            ->values();
    }

    public function subtotal(): float
    {
        return (float) $this->items()->sum('line_total');
    }
}
