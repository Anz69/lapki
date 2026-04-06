<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class MyBookingController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $bookings = request()->user()
            ->bookings()
            ->latest('start_at')
            ->get();

        return response()->json([
            'bookings' => $bookings,
        ]);
    }
}
