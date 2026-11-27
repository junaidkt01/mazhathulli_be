<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'slug',
        'title',
        'description',
        'category',
        'level',
        'duration',
        'mode',
        'language',
        'price',
        'schedule',
        'instructor_name',
        'instructor_role',
        'instructor_avatar',
        'instructor_bio',
        'is_featured',
        'highlights',
    ];

    protected $casts = [
        'price' => 'float',
        'is_featured' => 'boolean',
        'highlights' => 'array',
    ];

    public function modules()
    {
        return $this->hasMany(CourseModule::class)->orderBy('order_index');
    }

    public function faqs()
    {
        return $this->hasMany(CourseFaq::class)->orderBy('order_index');
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($course) {
            if (empty($course->uuid)) {
                $course->uuid = (string) Str::uuid();
            }
            if (empty($course->slug)) {
                $course->slug = Str::slug($course->title);
            }
        });
    }
}
