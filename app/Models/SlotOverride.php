<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SlotOverride extends Model
{
    protected $fillable = [
        'date',
        'time',
        'is_enabled',
        'reason',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_enabled' => 'boolean',
        ];
    }
}
