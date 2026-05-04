<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StockController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Auth\LoginController;

// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/', [StockController::class, 'index'])->name('dashboard');
    Route::get('/stock/{product}', [StockController::class, 'show'])->name('stock.show');
    Route::get('/history', [StockController::class, 'history'])->name('stock.history');
    Route::post('/stock', [StockController::class, 'store'])->name('stock.store');

    // Product Management
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::post('/categories', [ProductController::class, 'storeCategory'])->name('categories.store');
});