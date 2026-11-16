<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = [
        'instructor_id',
        'name',
        'description',
        'capacity',
        'price',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'price' => 'decimal:2',
        ];
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(CourseEnrollment::class);
    }

    public function enrolledCount(): int
    {
        return (int) ($this->enrolled_count
            ?? $this->enrollments()->where('status', 'enrolled')->count());
    }

    public function isFull(): bool
    {
        return $this->enrolledCount() >= $this->capacity;
    }

    public function scheduleLabel(): string
    {
        $lessons = $this->relationLoaded('lessons')
            ? $this->lessons->sortBy('starts_at')
            : $this->lessons()->orderBy('starts_at')->get();

        if ($lessons->isEmpty()) {
            return 'Bez vypísaných lekcií';
        }

        return $lessons
            ->map(fn (Lesson $lesson) => substr((string) $lesson->starts_at, 0, 5) . ' – ' . substr((string) $lesson->ends_at, 0, 5))
            ->implode(', ');
    }
}
