<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'slug',
        'title',
        'author',
        'category',
        'cover',
        'price',
        'paperback_price',
        'ebook_price',
        'original_price',
        'ebook_url',
        'language',
        'pages',
        'isbn',
        'published_date',
        'is_featured',
        'is_bestseller',
        'stock_quantity',
        'summary',
        'description',
    ];

    protected $casts = [
        'price' => 'float',
        'paperback_price' => 'float',
        'ebook_price' => 'float',
        'original_price' => 'float',
        'pages' => 'integer',
        'is_featured' => 'boolean',
        'is_bestseller' => 'boolean',
        'stock_quantity' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($book) {
            if (empty($book->uuid)) {
                $book->uuid = (string) Str::uuid();
            }
            if (empty($book->slug)) {
                $book->slug = Str::slug($book->title);
            }
        });
    }
}
