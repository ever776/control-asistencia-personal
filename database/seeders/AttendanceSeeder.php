<?php

namespace Database\Seeders;

use App\Models\AttendanceRecord;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::all();
        $statuses = ['presente', 'presente', 'presente', 'presente', 'ausente', 'tardanza', 'permiso'];

        $startDate = Carbon::create(2026, 1, 1);
        $endDate = now();
        $currentDate = $startDate->copy();

        while ($currentDate->lte($endDate)) {
            $date = $currentDate->toDateString();
            $dayOfWeek = $currentDate->dayOfWeek;

            if ($dayOfWeek != 0 && $dayOfWeek != 6) {
                foreach ($employees as $employee) {
                    $status = $statuses[array_rand($statuses)];

                    $entryHour = rand(7, 9);
                    $entryMinute = rand(0, 59);
                    $entryTime = sprintf('%02d:%02d:00', $entryHour, $entryMinute);

                    $exitHour = rand(17, 19);
                    $exitMinute = rand(0, 59);
                    $exitTime = sprintf('%02d:%02d:00', $exitHour, $exitMinute);

                    AttendanceRecord::create([
                        'employee_id' => $employee->id,
                        'date' => $date,
                        'entry_time' => $status === 'ausente' ? null : $entryTime,
                        'exit_time' => $status === 'ausente' ? null : $exitTime,
                        'status' => $status,
                        'observations' => null,
                    ]);
                }
            }

            $currentDate->addDay();
        }
    }
}
