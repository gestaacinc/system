<?php

namespace App\Models;

use App\Enums\CourseType;
use App\Enums\TesdaProgramType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'course_type',          // <-- Add this
        'tesda_program_type',   // <-- Add this
        'qualification',        // <-- Add this
        'level',                // <-- Add this
        'duration',             // <-- Add this
        'image_path',
        'sector_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'course_type' => CourseType::class,                // <-- Add this
        'tesda_program_type' => TesdaProgramType::class,   // <-- Add this
    ];

    public function batches(): HasMany
    {
        return $this->hasMany(Batch::class);
    }
     public function sector(): BelongsTo
    {
        return $this->belongsTo(Sector::class);
    }
}