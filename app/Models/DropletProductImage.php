<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DropletProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'droplet_product_id',
        'image_url',
        'order_index',
    ];

    public function product()
    {
        return $this->belongsTo(DropletProduct::class, 'droplet_product_id');
    }
}
