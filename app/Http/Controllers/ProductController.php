<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();

        return view('products', [
            'title' => 'Products',
            'products' => $products,
        ]);
    }
    public function show(Product $product)
    {
        $product->load('category');

        return view('product-detail', [
            'title' => 'Product Detail',
            'product' => $product,
        ]);
    }
}
