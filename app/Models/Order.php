<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'total',
        'status',
    ];

    protected $casts = [
        'total' => 'decimal:2',
    ];

    // Relationship: Order belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: Order has many order items
    public function items()
    {
        return $this->hasMany(OrderItem:: class);
    }
}
