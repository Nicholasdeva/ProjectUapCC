<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/dashboard', function () {
    return view('dashboard', [
        'stats' => [
            ['label' => 'Total Barang', 'value' => '1.284', 'change' => '+8,2%', 'icon' => 'bi-box-seam', 'tone' => 'blue'],
            ['label' => 'Total Kategori', 'value' => '18', 'change' => '+2 kategori', 'icon' => 'bi-grid', 'tone' => 'violet'],
            ['label' => 'Total Supplier', 'value' => '42', 'change' => '+4 supplier', 'icon' => 'bi-truck', 'tone' => 'green'],
            ['label' => 'Stok Menipis', 'value' => '12', 'change' => 'Perlu diperiksa', 'icon' => 'bi-exclamation-triangle', 'tone' => 'orange'],
        ],
        'activities' => [
            ['name' => 'Kertas A4 80gsm', 'type' => 'Barang masuk', 'quantity' => '+50 rim', 'time' => '10 menit lalu', 'user' => 'Andi Pratama', 'tone' => 'green'],
            ['name' => 'Tinta Printer Hitam', 'type' => 'Barang keluar', 'quantity' => '-3 pcs', 'time' => '35 menit lalu', 'user' => 'Siti Rahma', 'tone' => 'red'],
            ['name' => 'Kursi Kantor Ergonomis', 'type' => 'Barang masuk', 'quantity' => '+8 unit', 'time' => '1 jam lalu', 'user' => 'Budi Santoso', 'tone' => 'green'],
            ['name' => 'Kabel HDMI 2m', 'type' => 'Barang keluar', 'quantity' => '-2 pcs', 'time' => '2 jam lalu', 'user' => 'Andi Pratama', 'tone' => 'red'],
        ],
    ]);
})->name('dashboard');

Route::get('/barang', function () {
    return view('products.index', [
        'categories' => ['Elektronik', 'Alat Tulis', 'Furniture', 'Perlengkapan'],
        'products' => [
            ['sku' => 'ELK-001', 'name' => 'Laptop Lenovo ThinkPad E14', 'category' => 'Elektronik', 'supplier' => 'PT Sumber Teknologi', 'stock' => 24, 'unit' => 'unit', 'min_stock' => 5],
            ['sku' => 'ATK-014', 'name' => 'Kertas A4 80gsm', 'category' => 'Alat Tulis', 'supplier' => 'CV Paperindo', 'stock' => 8, 'unit' => 'rim', 'min_stock' => 10],
            ['sku' => 'FRN-008', 'name' => 'Kursi Kantor Ergonomis', 'category' => 'Furniture', 'supplier' => 'PT Furnitur Jaya', 'stock' => 16, 'unit' => 'unit', 'min_stock' => 4],
            ['sku' => 'ELK-023', 'name' => 'Tinta Printer Hitam', 'category' => 'Elektronik', 'supplier' => 'PT Sumber Teknologi', 'stock' => 3, 'unit' => 'pcs', 'min_stock' => 6],
            ['sku' => 'ATK-031', 'name' => 'Pulpen Gel Biru', 'category' => 'Alat Tulis', 'supplier' => 'CV Paperindo', 'stock' => 120, 'unit' => 'pcs', 'min_stock' => 20],
            ['sku' => 'PRL-005', 'name' => 'Dispenser Air Galon Bawah', 'category' => 'Perlengkapan', 'supplier' => 'CV Mitra Niaga', 'stock' => 7, 'unit' => 'unit', 'min_stock' => 3],
        ],
    ]);
})->name('products.index');
