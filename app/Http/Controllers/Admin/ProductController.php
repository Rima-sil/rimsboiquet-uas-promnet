<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $produks = Produk::with('category')->latest()->paginate(10);
        return view('admin.products.index', compact('produks'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'namaProduk' => 'required|string|max:255',
            'hargaProduk' => 'required|numeric|min:0',
            'deskripsiProduk' => 'required|string',
            'stok' => 'required|integer|min:0',
            'gambarProduk' => 'required|image|max:2048',
        ]);

        if ($request->hasFile('gambarProduk')) {
            $validated['gambarProduk'] = $request->file('gambarProduk')->store('products', 'public');
        }

        Produk::create($validated);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit(Produk $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Produk $product)
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'namaProduk' => 'required|string|max:255',
            'hargaProduk' => 'required|numeric|min:0',
            'deskripsiProduk' => 'required|string',
            'stok' => 'required|integer|min:0',
            'gambarProduk' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambarProduk')) {
            $validated['gambarProduk'] = $request->file('gambarProduk')->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diupdate');
    }

    public function destroy(Produk $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus');
    }
}
