<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStockTransactionRequest;
use App\Models\Product;
use App\Models\StockTransaction;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class StockTransactionController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $transactions = StockTransaction::query()
            ->with(['product', 'user', 'supplier'])
            ->when($request->filled('type'), function ($query) use ($request): void {
                $query->where('type', $request->string('type')->toString());
            })
            ->when($request->filled('product_id'), function ($query) use ($request): void {
                $query->where('product_id', $request->integer('product_id'));
            })
            ->latest('transaction_date')
            ->latest()
            ->get();

        if ($request->expectsJson() || ! view()->exists('stock-transactions.index')) {
            return response()->json(['transactions' => $transactions]);
        }

        return view('stock-transactions.index', [
            'transactions' => $transactions,
            'products' => Product::query()->with('supplier')->orderBy('name')->get(),
            'suppliers' => Supplier::query()->orderBy('name')->get(),
            'selectedType' => $request->string('type')->toString(),
        ]);
    }

    public function create(Request $request): RedirectResponse
    {
        $type = $request->string('type')->toString();

        return redirect()->route('stock-transactions.index', array_filter([
            'action' => $type === 'out' ? 'out' : 'in',
        ]));
    }

    /**
     * Record an incoming or outgoing stock transaction and update product stock atomically.
     */
    public function store(StoreStockTransactionRequest $request): RedirectResponse|JsonResponse
    {
        $data = $request->validated();
        $userId = $request->user()?->id ?? $data['user_id'] ?? User::query()->value('id');

        if (! $userId) {
            throw ValidationException::withMessages([
                'user_id' => 'User pencatat transaksi belum tersedia.',
            ]);
        }

        $transaction = DB::transaction(function () use ($data, $userId): StockTransaction {
            $product = Product::query()->lockForUpdate()->findOrFail($data['product_id']);
            $quantity = (int) $data['quantity'];

            if ($data['type'] === 'out') {
                if ($quantity > $product->stock) {
                    throw ValidationException::withMessages([
                        'quantity' => "Stok barang {$product->name} tidak mencukupi (tersedia: {$product->stock} {$product->unit}).",
                    ]);
                }

                $product->decrement('stock', $quantity);
            } else {
                $product->increment('stock', $quantity);
            }

            return StockTransaction::query()->create([
                'product_id' => $product->id,
                'user_id' => $userId,
                'supplier_id' => $data['type'] === 'in' ? ($data['supplier_id'] ?? null) : null,
                'type' => $data['type'],
                'quantity' => $quantity,
                'notes' => $data['notes'] ?? null,
                'transaction_date' => $data['transaction_date'] ?? now()->toDateString(),
            ]);
        });

        $transaction->load(['product', 'user', 'supplier']);

        if ($request->expectsJson()) {
            return response()->json(['transaction' => $transaction], 201);
        }

        return redirect()
            ->route('stock-transactions.index')
            ->with('success', 'Transaksi stok berhasil dicatat.');
    }

    public function show(Request $request, StockTransaction $stockTransaction): View|JsonResponse
    {
        $stockTransaction->load(['product', 'user', 'supplier']);

        if ($request->expectsJson() || ! view()->exists('stock-transactions.show')) {
            return response()->json(['transaction' => $stockTransaction]);
        }

        return view('stock-transactions.show', ['transaction' => $stockTransaction]);
    }
}
