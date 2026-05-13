<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;

Route::get('/', [MenuController::class, 'home']);

Route::get('/detail/{id}', [MenuController::class, 'detail']);

Route::get('/create', [MenuController::class, 'create']);

Route::post('/store', [MenuController::class, 'store']);

Route::get('/category/{kategori}', [MenuController::class, 'category']);

Route::get('/search', [MenuController::class, 'search']);

Route::post('/favorite/{id}', [MenuController::class, 'favorite']);

Route::get('/cart', [MenuController::class, 'showCart']);

Route::post('/cart/add/{id}', [MenuController::class, 'addToCart']);

Route::get('/cart/remove/{id}', [MenuController::class, 'removeCart']);

Route::get('/checkout', [MenuController::class, 'checkout']);

Route::post('/checkout/process', [MenuController::class, 'processCheckout']);

Route::get('/success', [MenuController::class, 'success']);