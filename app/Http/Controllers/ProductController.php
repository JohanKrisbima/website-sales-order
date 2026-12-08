<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->orderBy('code')
            ->paginate(15);

        return view('products.index', compact('products'));
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = Product::query()->create($request->validated());

        return redirect()
            ->route('products.index')
            ->with('status', "Produk {$product->code} berhasil ditambahkan.");
    }

    public function edit(Product $product): View
    {
        return view('products.edit', compact('product'));
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return redirect()
            ->route('products.index')
            ->with('status', "Produk {$product->code} berhasil diperbarui.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->salesOrderItems()->exists()) {
            return redirect()
                ->route('products.index')
                ->with('error', "Produk {$product->code} tidak dapat dihapus karena sudah digunakan pada Surat Pesanan.");
        }

        $code = $product->code;
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('status', "Produk {$code} berhasil dihapus.");
    }
}
