<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Models\Category;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = Category::all();

    return view('welcome', [
        'categories' => $categories,
    ]);
});

Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::get('/category', [CategoryController::class, 'index'])->name('category.index');

Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');
