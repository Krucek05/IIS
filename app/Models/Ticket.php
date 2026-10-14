<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    protected $fillable = [
        'user_id',
        'ticket_type_id',
        'price_paid',
        'valid_until',
        'remaining_entries',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'price_paid' => 'decimal:2',
            'valid_until' => 'date',
            'remaining_entries' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ticketType(): BelongsTo
    {
        return $this->belongsTo(TicketType::class);
    }

    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }
}
