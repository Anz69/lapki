<?php

namespace App\Enums;

enum BookingStatus: string
{
    case New = 'new';
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Done = 'done';
    case Cancelled = 'cancelled';
}
