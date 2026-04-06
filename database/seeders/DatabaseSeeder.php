<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DefaultSettingsSeeder::class,
            WeeklyScheduleSeeder::class,
        ]);

        User::query()->firstOrCreate(['email' => 'admin@lapki.app'], [
            'name' => 'Lapki Admin',
            'admin_login' => 'admin',
            'password' => bcrypt('password'),
            'is_admin' => true,
        ]);
    }
}
