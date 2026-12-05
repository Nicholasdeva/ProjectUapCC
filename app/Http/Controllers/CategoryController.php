<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $categories = Category::query()
            ->withCount('products')
            ->orderBy('name')
            ->get();

        if ($request->expectsJson() || ! view()->exists('categories.index')) {
            return response()->json(['categories' => $categories]);
        }

        return view('categories.index', ['categories' => $categories]);
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('categories.index', ['action' => 'create']);
    }

    public function store(StoreCategoryRequest $request): RedirectResponse|JsonResponse
    {
        $category = Category::query()->create($request->validated());

        if ($request->expectsJson()) {
            return response()->json(['category' => $category], 201);
        }

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function show(Request $request, Category $category): View|JsonResponse
    {
        $category->load('products');

        if ($request->expectsJson() || ! view()->exists('categories.show')) {
            return response()->json(['category' => $category]);
        }

        return view('categories.show', ['category' => $category]);
    }

    public function edit(Category $category): RedirectResponse
    {
        return redirect()->route('categories.index', ['edit' => $category->id]);
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse|JsonResponse
    {
        $category->update($request->validated());

        if ($request->expectsJson()) {
            return response()->json(['category' => $category->fresh()]);
        }

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Request $request, Category $category): RedirectResponse|JsonResponse
    {
        if ($category->products()->exists()) {
            $message = 'Kategori tidak dapat dihapus karena masih digunakan oleh data barang.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return redirect()
                ->route('categories.index')
                ->withErrors(['category' => $message]);
        }

        $category->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Kategori berhasil dihapus.']);
        }

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
