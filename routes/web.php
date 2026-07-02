<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/product', function () {
    return view('product',[
        'title' => 'Product Form',
    ]);
});

Route::post('/product', function () {
    // Handle product form submission
    return redirect('/product')->with('success', 'Product submitted successfully!');
});