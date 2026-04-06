<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'start_at',
        'duration_minutes',
        'status',
        'nail_shape',
        'design_type',
        'design_description',
        'contact_name',
        'contact_phone',
        'contact_telegram',
        'comment',
        'design_photos',
        'admin_note',
    ];

    protected function casts(): array
    {
        return [
            'start_at' => 'datetime',
            'duration_minutes' => 'integer',
            'design_photos' => 'array',
            'status' => BookingStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNotIn('status', [BookingStatus::Cancelled, BookingStatus::Done]);
    }
}
