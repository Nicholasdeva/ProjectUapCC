<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $productsQuery = Product::query()
            ->with(['category', 'supplier'])
            ->when($request->filled('q'), function ($query) use ($request): void {
                $search = '%'.$request->string('q')->toString().'%';
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('name', 'like', $search)
                        ->orWhere('sku', 'like', $search);
                });
            })
            ->when($request->filled('category_id'), function ($query) use ($request): void {
                $query->where('category_id', $request->integer('category_id'));
            })
            ->orderBy('name');

        $productRecords = $productsQuery->get();

        if ($request->expectsJson()) {
            return response()->json(['products' => $productRecords]);
        }

        $categories = Category::query()->orderBy('name')->pluck('name')->all();

        $products = $productRecords->map(fn (Product $product): array => [
            'id' => $product->id,
            'category_id' => $product->category_id,
            'supplier_id' => $product->supplier_id,
            'sku' => $product->sku,
            'name' => $product->name,
            'description' => $product->description,
            'category' => $product->category?->name ?? '-',
            'supplier' => $product->supplier?->name ?? '-',
            'stock' => $product->stock,
            'unit' => $product->unit,
            'min_stock' => $product->min_stock,
            'purchase_price' => $product->purchase_price,
        ])->all();

        return view('products.index', [
            'categories' => $categories,
            'products' => $products,
            'categoryRecords' => Category::query()->orderBy('name')->get(),
            'supplierRecords' => Supplier::query()->orderBy('name')->get(),
        ]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('products.index', ['action' => 'create']);
    }

    public function store(StoreProductRequest $request): RedirectResponse|JsonResponse
    {
        $data = $request->validated();
        $data['stock'] = $data['stock'] ?? 0;
        $data['min_stock'] = $data['min_stock'] ?? 0;

        $product = Product::query()->create($data)->load(['category', 'supplier']);

        if ($request->expectsJson()) {
            return response()->json(['product' => $product], 201);
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show(Request $request, Product $product): View|JsonResponse
    {
        $product->load(['category', 'supplier', 'stockTransactions.user', 'stockTransactions.supplier']);

        if ($request->expectsJson() || ! view()->exists('products.show')) {
            return response()->json(['product' => $product]);
        }

        return view('products.show', ['product' => $product]);
    }

    public function edit(Product $product): RedirectResponse
    {
        return redirect()->route('products.index', ['edit' => $product->id]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse|JsonResponse
    {
        $product->update($request->validated());

        if ($request->expectsJson()) {
            return response()->json(['product' => $product->fresh(['category', 'supplier'])]);
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        if ($product->stockTransactions()->exists()) {
            $message = 'Barang tidak dapat dihapus karena sudah memiliki riwayat transaksi stok.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return redirect()
                ->route('products.index')
                ->withErrors(['product' => $message]);
        }

        $product->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Barang berhasil dihapus.']);
        }

        return redirect()
            ->route('products.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}
