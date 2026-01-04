<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'nama_kategori',
        'deskripsi_kategori',
        'gambar_kategori',
    ];

    /**
     * Get all products in this category
     */
    public function produks()
    {
        return $this->hasMany(Produk::class, 'category_id');
    }
}
