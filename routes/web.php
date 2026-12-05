<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('barang', ProductController::class)
    ->parameters(['barang' => 'product'])
    ->names('products');

Route::resource('kategori', CategoryController::class)
    ->parameters(['kategori' => 'category'])
    ->names('categories');

Route::resource('supplier', SupplierController::class)
    ->parameters(['supplier' => 'supplier'])
    ->names('suppliers');

Route::resource('transaksi-stok', StockTransactionController::class)
    ->parameters(['transaksi-stok' => 'stockTransaction'])
    ->names('stock-transactions')
    ->only(['index', 'create', 'store', 'show']);
