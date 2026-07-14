<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');

        $orders = Order::with('user')
            ->withCount('items')
            ->when(
                $status && OrderStatus::tryFrom($status),
                fn ($query) => $query->where('status', $status)
            )
            ->latest()
            ->get();

        return view('admin.orders.index', [
            'title' => 'Orders',
            'orders' => $orders,
            'statuses' => OrderStatus::cases(),
            'currentStatus' => $status,
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.product']);

        return view('admin.orders.show', [
            'title' => 'Order #'.$order->id,
            'order' => $order,
            'statuses' => OrderStatus::cases(),
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::enum(OrderStatus::class)],
        ]);

        $newStatus = OrderStatus::from($validated['status']);
        $previousStatus = $order->status;

        if ($previousStatus === $newStatus) {
            return back()->with('success', 'Order status is unchanged.');
        }

        DB::transaction(function () use ($order, $previousStatus, $newStatus) {
            if ($newStatus === OrderStatus::Cancelled && $previousStatus !== OrderStatus::Cancelled) {
                $order->load('items');

                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        Product::whereKey($item->product_id)->increment('quantity', $item->quantity);
                    }
                }
            }

            $order->update(['status' => $newStatus]);
        });

        return back()->with('success', 'Order status updated to '.$newStatus->label().'.');
    }
}
