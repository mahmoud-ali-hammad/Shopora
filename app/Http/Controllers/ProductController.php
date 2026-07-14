<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $categoryId = $request->query('category');
        $sort = $request->query('sort', 'latest');

        $products = Product::with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('name', 'ilike', "%{$search}%")
                        ->orWhere('description', 'ilike', "%{$search}%");
                });
            })
            ->when(
                $categoryId && Category::whereKey($categoryId)->exists(),
                fn ($query) => $query->where('category_id', $categoryId)
            )
            ->when($sort === 'price_asc', fn ($query) => $query->orderBy('price'))
            ->when($sort === 'price_desc', fn ($query) => $query->orderByDesc('price'))
            ->when($sort === 'name', fn ($query) => $query->orderBy('name'))
            ->when(! in_array($sort, ['price_asc', 'price_desc', 'name'], true), fn ($query) => $query->latest())
            ->get();

        return view('products', [
            'title' => $search !== '' ? 'Search: '.$search : 'Products',
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'search' => $search,
            'selectedCategory' => $categoryId,
            'sort' => $sort,
        ]);
    }

    public function show(Product $product): View
    {
        $product->load('category');

        return view('product-detail', [
            'title' => 'Product Detail',
            'product' => $product,
        ]);
    }
}
