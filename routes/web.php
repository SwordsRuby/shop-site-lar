<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BasketController;
use App\Http\Controllers\OrderController;

// base routes
Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/product/{product}/show', [ProductController::class, 'show'])->name('products.show');

Route::middleware(['guest'])->group(function () {
    // register routes
    Route::get('/register', [AuthController::class, 'registerShow'])->name('registerShow');
    Route::post('/register', [AuthController::class, 'register'])->name('register');

    // login routes
    Route::get('/login', [AuthController::class, 'loginShow'])->name('loginShow');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

Route::middleware(['auth'])->group(function () {
    // logout route
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    // basket routes
    Route::get('/basket', [BasketController::class, 'index'])->name('basket.index');
    Route::post('/basket', [BasketController::class, 'store'])->name('basket.store');
    Route::delete('/basket/{cart}', [BasketController::class, 'destroy'])->name('basket.destroy');

    // orders routes
    Route::get('/dashboard', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/dashboard/{order}/show', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/dashboard/order', [OrderController::class, 'store'])->name('orders.store');
});

Route::middleware(['auth', 'user.admin'])->group(function () {
    // products routes
    Route::get('/productsAdmin', [ProductController::class, 'indexAdmin'])->name('products.indexAdmin');
    Route::get('/product/create', [ProductController::class, 'create'])->name('products.create');
    Route::get('/product/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::post('/product/create', [ProductController::class, 'store'])->name('products.store');
    Route::put('/product/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/product/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    // categories routes
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/category/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::get('/category/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::post('/category/create', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/category/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/category/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
});