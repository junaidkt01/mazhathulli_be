<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DropletProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'slug',
        'title',
        'category',
        'price',
        'image',
        'short_info',
        'description',
        'is_featured',
        'stock_quantity',
    ];

    protected $casts = [
        'price' => 'float',
        'is_featured' => 'boolean',
        'stock_quantity' => 'integer',
    ];

    public function images()
    {
        return $this->hasMany(DropletProductImage::class)->orderBy('order_index');
    }

    public function specs()
    {
        return $this->hasMany(DropletProductSpec::class);
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($product) {
            if (empty($product->uuid)) {
                $product->uuid = (string) Str::uuid();
            }
            if (empty($product->slug)) {
                $product->slug = Str::slug($product->title);
            }
        });
    }
}
