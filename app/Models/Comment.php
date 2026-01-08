<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $table = 'Comment';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'comment',
        'adminReply',
        'timestamp',
        'userId',
        'productId',
        'reply_date'
    ];

    protected $casts = [
        'timestamp' => 'datetime',
        'reply_date' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userId');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'productId');
    }
} 