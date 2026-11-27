<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AwardYear extends Model
{
    use HasFactory;

    protected $table = 'award_years';

    protected $fillable = [
        'year',
        'theme',
        'ceremony_date',
        'venue',
        'description',
        'cover_image',
    ];

    public function winners()
    {
        return $this->hasMany(AwardWinner::class, 'award_year_id');
    }

    public function gallery()
    {
        return $this->hasMany(AwardGallery::class, 'award_year_id');
    }
}
