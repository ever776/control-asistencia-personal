<?php

namespace Database\Seeders;

use App\Models\Schedule;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $schedules = [
            [
                'name' => 'Mañana',
                'entry_time' => '08:00',
                'exit_time' => '17:00',
                'type' => 'fijo',
                'is_active' => true,
            ],
            [
                'name' => 'Tarde',
                'entry_time' => '13:00',
                'exit_time' => '22:00',
                'type' => 'fijo',
                'is_active' => true,
            ],
            [
                'name' => 'Rotativo',
                'entry_time' => '09:00',
                'exit_time' => '18:00',
                'type' => 'rotativo',
                'is_active' => true,
            ],
        ];

        foreach ($schedules as $schedule) {
            Schedule::create($schedule);
        }
    }
}
