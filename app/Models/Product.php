<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'product_id';

    protected $fillable = [
        'nama_product',
        'deskripsi',
        'harga',
        'stok',
        'satuan',
        'category_id',
        'brand_id',
    ];

    /**
     * Relasi Many to One: Banyak Product milik satu Category.
     * (Inverse dari One to Many Category -> Product)
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    /**
     * Relasi Many to One: Banyak Product milik satu Brand.
     * (Inverse dari One to Many Brand -> Product)
     */
    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id', 'brand_id');
    }
}
