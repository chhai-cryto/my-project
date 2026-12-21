<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');

Route::get('/preview', function () {
    $products = [
        ['name' => 'Face Wash',  'price' => 8,  'description' => 'Gentle daily cleanser.', 'category' => 'Skincare'],
        ['name' => 'Toner',      'price' => 10, 'description' => 'Refreshing care.',       'category' => 'Skincare'],
        ['name' => 'Face Cream', 'price' => 15, 'description' => 'Daily moisturizer.',     'category' => 'Skincare'],
        ['name' => 'Sunscreen',  'price' => 12, 'description' => 'Sun protection.',        'category' => 'Skincare'],
    ];

    return view('preview', compact('products'));
});