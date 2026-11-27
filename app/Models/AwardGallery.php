<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AwardGallery extends Model
{
    use HasFactory;

    protected $table = 'award_gallery';

    protected $fillable = [
        'award_year_id',
        'category',
        'caption',
        'image_url',
    ];

    public function awardYear()
    {
        return $this->belongsTo(AwardYear::class, 'award_year_id');
    }
}
