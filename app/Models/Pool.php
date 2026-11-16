<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pool extends Model
{
    protected $fillable = [
        'name',
        'capacity',
        'water_temperature',
        'type',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'capacity' => 'integer',
            'water_temperature' => 'decimal:1',
            'is_active' => 'boolean',
        ];
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
    }

    public function openingHours(): HasMany
    {
        return $this->hasMany(OpeningHour::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(Incident::class);
    }

    public function currentVisitorsCount(): int
    {
        return (int) ($this->current_visitors
            ?? $this->active_visits_count
            ?? $this->visits()->whereNull('exited_at')->count());
    }

    public function freeSpots(): int
    {
        return max(0, $this->capacity - $this->currentVisitorsCount());
    }

    public function isFull(): bool
    {
        return $this->freeSpots() === 0;
    }
}
