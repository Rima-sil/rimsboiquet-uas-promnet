<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Produk;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('user_id', auth()->id())->with('produk')->get();
        $total = $cartItems->sum(function ($item) {
            return $item->produk->hargaProduk * $item->jumlah;
        });

        return view('user.cart.index', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
        ]);

        $cart = Cart::where('user_id', auth()->id())
            ->where('produk_id', $validated['produk_id'])
            ->first();

        if ($cart) {
            $cart->jumlah += $validated['jumlah'];
            $cart->save();
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'produk_id' => $validated['produk_id'],
                'jumlah' => $validated['jumlah'],
            ]);
        }

        return redirect()->route('user.cart.index')->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function update(Request $request, $id)
    {
        $cart = Cart::where('user_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        $cart->update($validated);

        return redirect()->route('user.cart.index')->with('success', 'Jumlah produk diupdate');
    }

    public function destroy($id)
    {
        $cart = Cart::where('user_id', auth()->id())->findOrFail($id);
        $cart->delete();

        return redirect()->route('user.cart.index')->with('success', 'Produk dihapus dari keranjang');
    }
}
