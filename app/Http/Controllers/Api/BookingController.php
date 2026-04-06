<?php

namespace App\Http\Controllers\Api;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Setting;
use App\Services\Booking\AvailabilityService;
use App\Services\Telegram\TelegramNotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class BookingController extends Controller
{
    public function store(
        StoreBookingRequest $request,
        TelegramNotificationService $telegramNotificationService,
        AvailabilityService $availabilityService
    ): JsonResponse
    {
        $startAt = Carbon::parse((string) $request->input('start_at'));
        if (! $availabilityService->isSlotBookable($startAt->copy()->startOfDay(), $startAt->format('H:i'))) {
            return response()->json([
                'message' => 'Selected slot is not available.',
            ], 422);
        }

        $duration = (int) Setting::getValue('booking_duration_minutes', 120);
        $photos = [];

        if ($request->hasFile('design_photos')) {
            foreach ($request->file('design_photos') as $photo) {
                $photos[] = $photo->store('booking-designs', 'public');
            }
        }

        $booking = Booking::query()->create([
            ...$request->safe()->except(['design_photos']),
            'user_id' => $request->user()->id,
            'start_at' => $startAt,
            'duration_minutes' => $duration,
            'status' => BookingStatus::New,
            'design_photos' => $photos,
        ]);

        $telegramNotificationService->notifyAdminsAboutBooking($booking);

        return response()->json([
            'message' => 'Booking created.',
            'booking' => $booking->fresh(),
        ], 201);
    }
}
