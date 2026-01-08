<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'Order';
    protected $primaryKey = 'id';
    public $timestamps = true;

    const CREATED_AT = 'createdAt';
    const UPDATED_AT = 'updatedAt';

    protected $fillable = [
        'userId',
        'total',
        'status',
        'address',
        'createdAt',
        'updatedAt'
    ];

    // Sipariş durumları için sabitler
    const STATUS_PENDING = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';

    protected $casts = [
        'createdAt' => 'datetime',
        'updatedAt' => 'datetime',
        'total' => 'float'
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'orderId');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'userId');
    }
} 