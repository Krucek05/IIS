<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketType extends Model
{
    protected $fillable = [
        'name',
        'price',
        'duration_minutes',
        'total_entries',
        'validity_days',
        'type',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'duration_minutes' => 'integer',
            'total_entries' => 'integer',
            'validity_days' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    public function validityLabel(): string
    {
        $parts = [];

        if ($this->total_entries !== null) {
            $parts[] = $this->total_entries === 1
                ? '1 vstup'
                : $this->total_entries . ' vstupov';
        }

        if ($this->duration_minutes !== null) {
            $parts[] = $this->duration_minutes . ' minút';
        }

        if ($this->validity_days !== null) {
            $parts[] = 'platnosť ' . $this->validity_days . ' dní';
        }

        return $parts !== [] ? implode(' · ', $parts) : 'Jednorazový vstup';
    }
}
