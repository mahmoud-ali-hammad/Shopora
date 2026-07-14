<?php

namespace App\Http\Controllers\Client;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private Cart $cart) {}

    public function create(Request $request): View|RedirectResponse
    {
        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        return view('checkout.create', [
            'title' => 'Checkout',
            'items' => $items,
            'subtotal' => $this->cart->subtotal(),
            'user' => $request->user(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $items = $this->cart->items();

        if ($items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $validated = $request->validate([
            'shipping_name' => ['required', 'string', 'max:255'],
            'shipping_phone' => ['required', 'string', 'max:40'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'shipping_city' => ['required', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $order = DB::transaction(function () use ($request, $validated, $items) {
                foreach ($items as $item) {
                    $product = Product::query()
                        ->whereKey($item->product->id)
                        ->lockForUpdate()
                        ->first();

                    if (! $product || $product->quantity < $item->quantity) {
                        $name = $product?->name ?? $item->product->name;
                        $available = $product?->quantity ?? 0;

                        throw new \RuntimeException(
                            "Not enough stock for \"{$name}\". Only {$available} left."
                        );
                    }
                }

                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'status' => OrderStatus::Pending,
                    'total' => $this->cart->subtotal(),
                    'shipping_name' => $validated['shipping_name'],
                    'shipping_phone' => $validated['shipping_phone'],
                    'shipping_address' => $validated['shipping_address'],
                    'shipping_city' => $validated['shipping_city'],
                    'notes' => $validated['notes'] ?? null,
                ]);

                foreach ($items as $item) {
                    $product = Product::query()
                        ->whereKey($item->product->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'unit_price' => $product->price,
                        'quantity' => $item->quantity,
                        'line_total' => $item->quantity * (float) $product->price,
                    ]);

                    $product->decrement('quantity', $item->quantity);
                }

                return $order;
            });
        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }

        $this->cart->clear();

        return redirect()
            ->route('checkout.success', $order)
            ->with('success', 'Your order was placed successfully.');
    }

    public function success(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load('items');

        return view('checkout.success', [
            'title' => 'Order Placed',
            'order' => $order,
        ]);
    }
}
