<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\Supplier;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalProducts = Product::query()->count();
        $totalCategories = Category::query()->count();
        $totalSuppliers = Supplier::query()->count();
        $lowStockCount = Product::query()->whereColumn('stock', '<=', 'min_stock')->count();

        $stats = [
            [
                'label' => 'Total Barang',
                'value' => number_format($totalProducts, 0, ',', '.'),
                'change' => 'Item terdaftar',
                'icon' => 'bi-box-seam',
                'tone' => 'blue',
            ],
            [
                'label' => 'Total Kategori',
                'value' => number_format($totalCategories, 0, ',', '.'),
                'change' => 'Kategori aktif',
                'icon' => 'bi-grid',
                'tone' => 'violet',
            ],
            [
                'label' => 'Total Supplier',
                'value' => number_format($totalSuppliers, 0, ',', '.'),
                'change' => 'Pemasok aktif',
                'icon' => 'bi-truck',
                'tone' => 'green',
            ],
            [
                'label' => 'Stok Menipis',
                'value' => number_format($lowStockCount, 0, ',', '.'),
                'change' => $lowStockCount > 0 ? 'Perlu diperiksa' : 'Semua aman',
                'icon' => 'bi-exclamation-triangle',
                'tone' => 'orange',
            ],
        ];

        $activities = StockTransaction::query()
            ->with(['product', 'user'])
            ->latest()
            ->limit(5)
            ->get()
            ->map(function (StockTransaction $transaction): array {
                $isIn = $transaction->type === 'in';
                $unit = $transaction->product?->unit ?? 'unit';

                return [
                    'name' => $transaction->product?->name ?? '-',
                    'type' => $isIn ? 'Barang masuk' : 'Barang keluar',
                    'quantity' => ($isIn ? '+' : '-').$transaction->quantity.' '.$unit,
                    'time' => $transaction->created_at?->diffForHumans() ?? '-',
                    'user' => $transaction->user?->name ?? 'Sistem',
                    'tone' => $isIn ? 'green' : 'red',
                ];
            })
            ->all();

        return view('dashboard', [
            'stats' => $stats,
            'activities' => $activities,
        ]);
    }
}
