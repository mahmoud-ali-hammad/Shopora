<?php

use App\Enums\UserRole;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Client\ProfileController;
use App\Http\Controllers\ProductController;
use App\Models\Category;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $categories = Category::all();

    return view('welcome', [
        'title' => 'Home',
        'categories' => $categories,
    ]);
})->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::post('/logout', LogoutController::class)->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:'.UserRole::Client->value])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
});

// Placeholder routes so role-based redirects resolve until dashboards are built
Route::middleware(['auth', 'role:'.UserRole::SuperAdmin->value])
    ->get('/super-admin/admins', fn () => view('auth.placeholder', [
        'title' => 'Manage Admins',
        'heading' => 'Super Admin',
        'message' => 'Admin management is coming next.',
    ]))
    ->name('super-admin.admins.index');

Route::middleware(['auth', 'role:'.UserRole::Admin->value])
    ->get('/admin/dashboard', fn () => view('auth.placeholder', [
        'title' => 'Admin Dashboard',
        'heading' => 'Admin Dashboard',
        'message' => 'Dashboard tools are coming next.',
    ]))
    ->name('admin.dashboard');
