<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany; // <-- Add this use statement

class Batch extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'name',
        'start_date',
        'end_date',
        'total_slots',
        'price',
        'schedule_type',
        'is_private',
        'is_active',
    ];

    protected $casts = [
        'is_private' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    // NEW: Define the relationship to the Enrollment model
    // A batch can have many enrollments.
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }
        public function schedules(): HasMany
    {
        return $this->hasMany(BatchSchedule::class);
    }
}