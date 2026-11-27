<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'item_type',
        'item_id',
        'title',
        'author',
        'cover',
        'price',
        'quantity',
        'total',
    ];

    protected $casts = [
        'price' => 'float',
        'quantity' => 'integer',
        'total' => 'float',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
