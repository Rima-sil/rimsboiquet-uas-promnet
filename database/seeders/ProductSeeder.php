<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'category_id' => 1,
                'namaProduk' => 'Bunga Papan Grand Opening',
                'hargaProduk' => 500000,
                'deskripsiProduk' => 'Bunga papan ucapan selamat ukuran 2x1 meter dengan bunga segar.',
                'stok' => 10,
                'gambarProduk' => 'products/dummy.jpg',
            ],
            [
                'category_id' => 2,
                'namaProduk' => 'Rose Bouquet Pink',
                'hargaProduk' => 150000,
                'deskripsiProduk' => 'Buket bunga mawar pink segar isi 10 tangkai.',
                'stok' => 20,
                'gambarProduk' => 'products/dummy.jpg',
            ],
            [
                'category_id' => 2,
                'namaProduk' => 'Sunflower Vibes',
                'hargaProduk' => 120000,
                'deskripsiProduk' => 'Buket bunga matahari cerah cocok untuk wisuda.',
                'stok' => 15,
                'gambarProduk' => 'products/dummy.jpg',
            ],
            [
                'category_id' => 3,
                'namaProduk' => 'Orchid Vase',
                'hargaProduk' => 350000,
                'deskripsiProduk' => 'Vas bunga anggrek bulan premium.',
                'stok' => 5,
                'gambarProduk' => 'products/dummy.jpg',
            ],
        ];

        foreach ($products as $product) {
            Produk::create($product);
        }
    }
}
