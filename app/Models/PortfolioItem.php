<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioItem extends Model
{
    protected $fillable = [
        'title',
        'caption',
        'tags',
        'images',
        'is_published',
        'published_at',
        'telegram_message_id',
        'telegram_channel_post_url',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'images' => 'array',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }
}
