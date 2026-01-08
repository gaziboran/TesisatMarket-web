<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'Product';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'categoryId',
        'stock'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'categoryId');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'productId');
    }

    public function cartItems()
    {
        return $this->hasMany(Cart::class, 'productId');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'productId');
    }
} 