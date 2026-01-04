<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Category;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $query = Produk::with('category');

        // Filter by category
        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        // Search by product name
        if ($request->has('search') && $request->search != '') {
            $query->where('namaProduk', 'like', '%' . $request->search . '%');
        }

        $produks = $query->where('stok', '>', 0)->paginate(12);

        return view('user.dashboard', compact('produks', 'categories'));
    }

    public function show($id)
    {
        $produk = Produk::with('category')->findOrFail($id);
        return view('user.products.show', compact('produk'));
    }
}
