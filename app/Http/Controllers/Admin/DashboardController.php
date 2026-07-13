<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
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
                'low_stock' => Product::where('quantity', '<=', 5)->count(),
            ],
            'recentProducts' => Product::with('category')->latest()->take(5)->get(),
            'recentClients' => User::clients()->latest()->take(5)->get(),
        ]);
    }
}
