<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('user_id', auth()->id())->with('produk')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('user.cart.index')->with('error', 'Keranjang belanja kosong');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->produk->hargaProduk * $item->jumlah;
        });

        return view('user.checkout.index', compact('cartItems', 'total'));
    }

    public function process(Request $request)
    {
        $validated = $request->validate([
            'nama_penerima' => 'required|string|max:255',
            'alamat_pengiriman' => 'required|string',
            'nomor_telepon' => 'required|string|max:20',
            'catatan' => 'nullable|string',
        ]);

        $cartItems = Cart::where('user_id', auth()->id())->with('produk')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('user.cart.index')->with('error', 'Keranjang belanja kosong');
        }

        DB::beginTransaction();

        try {
            $total = $cartItems->sum(function ($item) {
                return $item->produk->hargaProduk * $item->jumlah;
            });

            $order = Order::create([
                'user_id' => auth()->id(),
                'nomor_pesanan' => Order::generateOrderNumber(),
                'total_harga' => $total,
                'status' => 'pending',
                'nama_penerima' => $validated['nama_penerima'],
                'alamat_pengiriman' => $validated['alamat_pengiriman'],
                'nomor_telepon' => $validated['nomor_telepon'],
                'catatan' => $validated['catatan'] ?? null,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'produk_id' => $item->produk_id,
                    'jumlah' => $item->jumlah,
                    'harga_satuan' => $item->produk->hargaProduk,
                    'subtotal' => $item->produk->hargaProduk * $item->jumlah,
                ]);
            }

            // Clear cart
            Cart::where('user_id', auth()->id())->delete();

            DB::commit();

            return redirect()->route('user.orders.index')->with('success', 'Pesanan berhasil dibuat!');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memproses pesanan');
        }
    }
}
