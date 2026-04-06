<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class DefaultSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            'slot_step_minutes' => 30,
            'booking_duration_minutes' => 120,
            'booking_buffer_minutes' => 0,
            'telegram_admin_ids' => [],
            'telegram_channel_id' => null,
        ];

        foreach ($settings as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
