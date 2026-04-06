<?php

namespace Database\Seeders;

use App\Models\WeeklySchedule;
use Illuminate\Database\Seeder;

class WeeklyScheduleSeeder extends Seeder
{
    public function run(): void
    {
        for ($day = 1; $day <= 6; $day++) {
            WeeklySchedule::query()->updateOrCreate(
                [
                    'weekday' => $day,
                    'start_time' => '10:00:00',
                    'end_time' => '19:00:00',
                ],
                ['is_enabled' => true]
            );
        }
    }
}
