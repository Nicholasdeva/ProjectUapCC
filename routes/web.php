<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::redirect('/', '/dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin')->group(function (): void {
        Route::resource('barang', ProductController::class)
            ->parameters(['barang' => 'product'])
            ->names('products')
            ->except(['index', 'show']);

        Route::resource('kategori', CategoryController::class)
            ->parameters(['kategori' => 'category'])
            ->names('categories');

        Route::resource('supplier', SupplierController::class)
            ->parameters(['supplier' => 'supplier'])
            ->names('suppliers');
    });

    Route::resource('barang', ProductController::class)
        ->parameters(['barang' => 'product'])
        ->names('products')
        ->only(['index', 'show']);

    Route::resource('transaksi-stok', StockTransactionController::class)
        ->parameters(['transaksi-stok' => 'stockTransaction'])
        ->names('stock-transactions')
        ->only(['index', 'create', 'store', 'show']);
});
