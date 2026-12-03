<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('products.index'));

// Must come BEFORE the resource route, or "manage" is treated as a product ID
Route::get('/products/manage', [ProductController::class, 'manage'])->name('products.manage');

Route::resource('products', ProductController::class);
