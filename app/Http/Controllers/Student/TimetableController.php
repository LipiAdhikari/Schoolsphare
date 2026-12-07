<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\TimetableEntry;
use Illuminate\View\View;

class TimetableController extends Controller
{
    /**
     * Display the timetable for the authenticated student's current section.
     */
    public function index(): View
    {
        $student = auth()->user()->studentProfile;
        abort_if(! $student, 404, 'No student profile is linked to your account.');

        $currentYear = AcademicYear::current()->first();
        $section = $student->currentEnrollment?->classSection;

        $entries = collect();
        if ($currentYear && $section) {
            $entries = TimetableEntry::with(['subject', 'teacher'])
                ->forYear($currentYear->id)
                ->where('class_section_id', $section->id)
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get();
        }

        return view('student.timetable.index', compact('entries', 'currentYear', 'section'));
    }
}
