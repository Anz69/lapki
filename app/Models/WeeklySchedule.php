<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklySchedule extends Model
{
    protected $fillable = [
        'weekday',
        'start_time',
        'end_time',
        'is_enabled',
    ];

    protected function casts(): array
    {
        return [
            'weekday' => 'integer',
            'is_enabled' => 'boolean',
        ];
    }
}
