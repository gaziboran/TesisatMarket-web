<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlumberRequest extends Model
{
    protected $table = 'plumber_requests';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $primaryKey = 'id';

    const CREATED_AT = 'createdAt';
    const UPDATED_AT = 'updatedAt';

    protected $fillable = [
        'id',
        'userId',
        'address',
        'phoneNumber',
        'problemDescription',
        'status',
        'image',
        'rating',
        'comment',
        'unitType',
        'detectedCategory',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'userId');
    }
}
