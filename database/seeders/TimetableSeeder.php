<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\TimetableEntry;
use App\Models\TeachingAssignment;
use Database\Seeders\Concerns\PreventsProductionSeeding;
use Illuminate\Database\Seeder;

class TimetableSeeder extends Seeder
{
    use PreventsProductionSeeding;

    /**
     * Seed a small weekly timetable from the existing teaching allocations.
     */
    public function run(): void
    {
        $this->guardDemoData();

        $currentYear = AcademicYear::current()->first();

        if (! $currentYear) {
            return;
        }

        $assignments = TeachingAssignment::with(['classSection', 'subject'])
            ->where('academic_year_id', $currentYear->id)
            ->get();

        if ($assignments->isEmpty()) {
            return;
        }

        // Two weekly periods per allocation so the grid has realistic content.
        $slots = [
            ['day_of_week' => 1, 'start_time' => '09:00:00', 'end_time' => '10:00:00'],
            ['day_of_week' => 3, 'start_time' => '11:00:00', 'end_time' => '12:00:00'],
        ];

        foreach ($assignments as $assignment) {
            foreach ($slots as $slot) {
                TimetableEntry::updateOrCreate(
                    [
                        'academic_year_id' => $currentYear->id,
                        'class_section_id' => $assignment->class_section_id,
                        'subject_id' => $assignment->subject_id,
                        'teacher_id' => $assignment->teacher_id,
                        'day_of_week' => $slot['day_of_week'],
                        'start_time' => $slot['start_time'],
                    ],
                    [
                        'end_time' => $slot['end_time'],
                        'room_number' => $assignment->classSection?->room_number ?? 'Room 101',
                    ]
                );
            }
        }
    }
}
