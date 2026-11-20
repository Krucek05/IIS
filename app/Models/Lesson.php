<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    protected $fillable = [
        'course_id',
        'pool_id',
        'date',
        'starts_at',
        'ends_at',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
        ];
    }

    public function dateLabel(): string
    {
        $timeStr = substr((string) $this->starts_at, 0, 5) . ' – ' . substr((string) $this->ends_at, 0, 5);
        if ($this->date) {
            $dateStr = $this->date->format('d. m. Y');
            if ($this->date->isToday()) {
                return $dateStr . ' · ' . $timeStr . ' (Dnes)';
            }
            return $dateStr . ' · ' . $timeStr;
        }

        return $timeStr;
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function pool(): BelongsTo
    {
        return $this->belongsTo(Pool::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }
}
