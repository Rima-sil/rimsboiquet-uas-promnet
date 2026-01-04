<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\SoftDeletes;

class produk extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'gambarProduk',
        'namaProduk',
        'hargaProduk',
        'deskripsiProduk',
        'stok',
    ];

    protected $dates = ['deleted_at'];


    /**
     * Get the category that owns the product
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Get all order items for this product
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'produk_id');
    }

    /**
     * Get all cart items for this product
     */
    public function cartItems()
    {
        return $this->hasMany(Cart::class, 'produk_id');
    }
}
