<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Produk;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'customer@test.com')->first();
        $product1 = Produk::find(1);
        $product2 = Produk::find(2);

        if ($user && $product1 && $product2) {
            // Order 1 (Pending)
            $order1 = Order::create([
                'user_id' => $user->id,
                'nomor_pesanan' => Order::generateOrderNumber(),
                'total_harga' => $product1->hargaProduk,
                'status' => 'pending',
                'nama_penerima' => 'Budi Santoso',
                'alamat_pengiriman' => 'Jl. Merdeka No. 10, Jakarta',
                'nomor_telepon' => '081234567890',
                'catatan' => 'Tolong dikirim pagi',
            ]);

            OrderItem::create([
                'order_id' => $order1->id,
                'produk_id' => $product1->id,
                'jumlah' => 1,
                'harga_satuan' => $product1->hargaProduk,
                'subtotal' => $product1->hargaProduk,
            ]);

            // Order 2 (Selesai)
            $order2 = Order::create([
                'user_id' => $user->id,
                'nomor_pesanan' => Order::generateOrderNumber(),
                'total_harga' => $product2->hargaProduk * 2,
                'status' => 'selesai',
                'nama_penerima' => 'Siti Aminah',
                'alamat_pengiriman' => 'Jl. Sudirman No. 45, Bandung',
                'nomor_telepon' => '089876543210',
                'catatan' => null,
            ]);

            OrderItem::create([
                'order_id' => $order2->id,
                'produk_id' => $product2->id,
                'jumlah' => 2,
                'harga_satuan' => $product2->hargaProduk,
                'subtotal' => $product2->hargaProduk * 2,
            ]);
        }
    }
}
