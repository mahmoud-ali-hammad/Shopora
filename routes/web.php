<?php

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

Route::get('/category', function () {
    $categories = Category::all();

    return view('category', [
        'title' => 'Categories',
        'categories' => $categories,
    ]);
})->name('category.form');
