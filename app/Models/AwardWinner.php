<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AwardWinner extends Model
{
    use HasFactory;

    protected $fillable = [
        'award_year_id',
        'category',
        'winner_name',
        'work_title',
        'photo',
        'summary',
        'citation',
    ];

    public function awardYear()
    {
        return $this->belongsTo(AwardYear::class, 'award_year_id');
    }
}
