<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use App\Models\Supplier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupplierController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $suppliers = Supplier::query()
            ->withCount('products')
            ->orderBy('name')
            ->get();

        if ($request->expectsJson() || ! view()->exists('suppliers.index')) {
            return response()->json(['suppliers' => $suppliers]);
        }

        return view('suppliers.index', ['suppliers' => $suppliers]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('suppliers.index', ['action' => 'create']);
    }

    public function store(StoreSupplierRequest $request): RedirectResponse|JsonResponse
    {
        $supplier = Supplier::query()->create($request->validated());

        if ($request->expectsJson()) {
            return response()->json(['supplier' => $supplier], 201);
        }

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function show(Request $request, Supplier $supplier): View|JsonResponse
    {
        $supplier->load('products');

        if ($request->expectsJson() || ! view()->exists('suppliers.show')) {
            return response()->json(['supplier' => $supplier]);
        }

        return view('suppliers.show', ['supplier' => $supplier]);
    }

    public function edit(Supplier $supplier): RedirectResponse
    {
        return redirect()->route('suppliers.index', ['edit' => $supplier->id]);
    }

    public function update(UpdateSupplierRequest $request, Supplier $supplier): RedirectResponse|JsonResponse
    {
        $supplier->update($request->validated());

        if ($request->expectsJson()) {
            return response()->json(['supplier' => $supplier->fresh()]);
        }

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy(Request $request, Supplier $supplier): RedirectResponse|JsonResponse
    {
        $supplier->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Supplier berhasil dihapus.']);
        }

        return redirect()
            ->route('suppliers.index')
            ->with('success', 'Supplier berhasil dihapus.');
    }
}
