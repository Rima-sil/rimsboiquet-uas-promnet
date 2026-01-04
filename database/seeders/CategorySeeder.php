<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'nama_kategori' => 'Bunga Papan',
                'deskripsi_kategori' => 'Bunga papan untuk ucapan selamat atau duka cita',
                'gambar_kategori' => null,
            ],
            [
                'nama_kategori' => 'Hand Bouquet',
                'deskripsi_kategori' => 'Rangkaian bunga tangan cantik untuk hadiah spesial',
                'gambar_kategori' => null,
            ],
            [
                'nama_kategori' => 'Bunga Meja',
                'deskripsi_kategori' => 'Hiasan bunga meja untuk mempercantik ruangan',
                'gambar_kategori' => null,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
