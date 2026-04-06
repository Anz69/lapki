<?php

namespace App\Services\Booking;

use App\Models\Booking;
use App\Models\ScheduleOverride;
use App\Models\Setting;
use App\Models\SlotOverride;
use App\Models\WeeklySchedule;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class AvailabilityService
{
    public function isSlotBookable(Carbon $date, string $time): bool
    {
        return $this->slotsForDate($date)
            ->contains(fn (array $slot): bool => $slot['time'] === $time && $slot['status'] === 'active');
    }

    public function slotsForDate(Carbon $date): Collection
    {
        $override = ScheduleOverride::query()->whereDate('date', $date)->first();
        if ($override?->is_closed) {
            return collect();
        }

        [$startTime, $endTime] = $this->resolveWindow($date, $override);
        if (! $startTime || ! $endTime || $startTime >= $endTime) {
            return collect();
        }

        $slotMinutes = (int) Setting::getValue('slot_step_minutes', 30);
        $duration = (int) Setting::getValue('booking_duration_minutes', 120);
        $buffer = (int) Setting::getValue('booking_buffer_minutes', 0);

        $dayStart = Carbon::parse($date->toDateString().' '.$startTime);
        $dayEnd = Carbon::parse($date->toDateString().' '.$endTime);

        $busy = Booking::query()
            ->active()
            ->whereDate('start_at', $date)
            ->get(['start_at', 'duration_minutes'])
            ->map(fn (Booking $booking): array => [
                'start' => $booking->start_at->copy(),
                'end' => $booking->start_at->copy()->addMinutes($booking->duration_minutes + $buffer),
            ]);

        $slotOverrides = SlotOverride::query()
            ->whereDate('date', $date)
            ->get()
            ->keyBy(fn (SlotOverride $slotOverride): string => (string) $slotOverride->time);

        $slots = collect();
        for ($cursor = $dayStart->copy(); $cursor->lt($dayEnd); $cursor->addMinutes($slotMinutes)) {
            $slotEnd = $cursor->copy()->addMinutes($duration);
            if ($slotEnd->gt($dayEnd)) {
                break;
            }

            $time = $cursor->format('H:i:s');
            $overrideState = $slotOverrides->get($time)?->is_enabled;
            $isBooked = $busy->contains(fn (array $range): bool => $cursor->lt($range['end']) && $slotEnd->gt($range['start']));
            $isActive = $overrideState ?? ! $isBooked;

            $slots->push([
                'time' => $cursor->format('H:i'),
                'status' => $isBooked ? 'booked' : ($isActive ? 'active' : 'disabled'),
            ]);
        }

        return $slots;
    }

    protected function resolveWindow(Carbon $date, ?ScheduleOverride $override): array
    {
        if ($override && $override->start_time && $override->end_time) {
            return [$override->start_time, $override->end_time];
        }

        $weekday = (int) $date->dayOfWeekIso;
        $intervals = WeeklySchedule::query()
            ->where('weekday', $weekday)
            ->where('is_enabled', true)
            ->orderBy('start_time')
            ->get();

        if ($intervals->isEmpty()) {
            return [null, null];
        }

        return [
            $intervals->first()->start_time,
            $intervals->last()->end_time,
        ];
    }
}
