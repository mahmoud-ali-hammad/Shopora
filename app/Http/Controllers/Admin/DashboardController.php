<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'title' => 'Dashboard',
            'stats' => [
                'categories' => Category::count(),
                'products' => Product::count(),
                'clients' => User::clients()->count(),
                'pending_orders' => Order::where('status', OrderStatus::Pending)->count(),
                'low_stock' => Product::where('quantity', '<=', 5)->count(),
            ],
            'recentProducts' => Product::with('category')->latest()->take(5)->get(),
            'recentOrders' => Order::with('user')->latest()->take(5)->get(),
        ]);
    }
}
