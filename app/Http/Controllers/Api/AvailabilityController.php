<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Booking\AvailabilityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AvailabilityController extends Controller
{
    public function __invoke(Request $request, AvailabilityService $availabilityService): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d'],
        ]);

        $slots = $availabilityService->slotsForDate(Carbon::parse($validated['date']));

        return response()->json([
            'date' => $validated['date'],
            'slots' => $slots,
        ]);
    }
}
