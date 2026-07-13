<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function __invoke(): View
    {
        $clientsByMonth = User::clients()
            ->orderBy('created_at')
            ->get()
            ->groupBy(fn (User $user) => $user->created_at->format('Y-m'))
            ->map->count();

        $productsByCategory = Category::withCount('products')
            ->orderByDesc('products_count')
            ->get();

        return view('admin.analytics', [
            'title' => 'Client Analytics',
            'stats' => [
                'total_clients' => User::clients()->count(),
                'new_clients_30d' => User::clients()->where('created_at', '>=', now()->subDays(30))->count(),
                'total_products' => Product::count(),
                'total_categories' => Category::count(),
                'inventory_units' => (int) Product::sum('quantity'),
                'catalog_value' => (float) Product::selectRaw('COALESCE(SUM(price * quantity), 0) as value')->value('value'),
            ],
            'clientsByMonth' => $clientsByMonth,
            'productsByCategory' => $productsByCategory,
            'recentClients' => User::clients()->latest()->take(10)->get(),
        ]);
    }
}
