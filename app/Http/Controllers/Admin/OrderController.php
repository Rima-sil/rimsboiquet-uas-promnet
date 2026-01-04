<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with([
            'user',
            'orderItems.produk' => function ($query) {
                $query->withTrashed();
            }
        ])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:pending,diproses,dikirim,selesai,dibatalkan'
        ]);

        // Get the old status before update
        $oldStatus = $order->status;
        $newStatus = $validated['status'];

        try {
            DB::transaction(function () use ($order, $validated, $oldStatus, $newStatus, $id) {
                // Reduce stock when order is approved (status changes from pending to diproses/dikirim/selesai)
                if ($oldStatus === 'pending' && in_array($newStatus, ['diproses', 'dikirim', 'selesai'])) {
                    // Load order items with products including soft deleted ones
                    $order->load([
                        'orderItems.produk' => function ($query) {
                            $query->withTrashed();
                        }
                    ]);

                    // Reduce stock for each product
                    foreach ($order->orderItems as $item) {
                        if ($item->produk) {
                            $produk = $item->produk;

                            // Check if stock is sufficient
                            if ($produk->stok >= $item->jumlah) {
                                $produk->stok -= $item->jumlah;
                                $produk->save();
                            } else {
                                // If stock is insufficient, throw exception to trigger rollback
                                throw new \Exception("Stok tidak cukup untuk produk: {$produk->namaProduk}. Stok tersedia: {$produk->stok}, Diminta: {$item->jumlah}");
                            }
                        }
                    }
                }

                // Restore stock if order is cancelled after being approved
                if (in_array($oldStatus, ['diproses', 'dikirim', 'selesai']) && $newStatus === 'dibatalkan') {
                    // Load order items with products including soft deleted ones
                    $order->load([
                        'orderItems.produk' => function ($query) {
                            $query->withTrashed();
                        }
                    ]);

                    // Restore stock for each product
                    foreach ($order->orderItems as $item) {
                        if ($item->produk) {
                            $produk = $item->produk;
                            $produk->stok += $item->jumlah;
                            $produk->save();
                        }
                    }
                }

                $order->update($validated);
            });
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.orders.show', $id)
                ->with('error', $e->getMessage());
        }

        return redirect()->route('admin.orders.show', $id)->with('success', 'Status pesanan berhasil diupdate');
    }
}
