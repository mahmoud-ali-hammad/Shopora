<?php

namespace App\Http\Controllers;

use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        return view('category', [
            'title' => 'Categories',
            'categories' => $categories,
        ]);
    }

    public function show(Category $category)
    {
        $products = $category->products;

        return view('category-products', [
            'title' => $category->name,
            'category' => $category,
            'products' => $products,
        ]);
    }
}
