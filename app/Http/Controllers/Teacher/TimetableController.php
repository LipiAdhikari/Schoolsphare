<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\TimetableEntry;
use Illuminate\View\View;

class TimetableController extends Controller
{
    /**
     * Display the authenticated teacher's weekly timetable.
     */
    public function index(): View
    {
        $currentYear = AcademicYear::current()->first();

        $entries = collect();
        if ($currentYear) {
            $entries = TimetableEntry::with(['classSection.schoolClass', 'subject'])
                ->forYear($currentYear->id)
                ->where('teacher_id', auth()->id())
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get();
        }

        return view('teacher.timetable.index', compact('entries', 'currentYear'));
    }
}
