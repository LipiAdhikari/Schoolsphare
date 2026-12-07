<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\TimetableEntry;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TimetableController extends Controller
{
    /**
     * Display the timetable for a child linked to the guardian account.
     */
    public function index(Request $request): View
    {
        $guardian = auth()->user()->guardianProfile;
        abort_if(! $guardian, 404, 'No guardian profile is linked to your account.');

        $children = $guardian->students()->with('currentEnrollment.classSection.schoolClass')->get();
        $selectedStudentId = $request->filled('student_id')
            ? (int) $request->input('student_id')
            : $children->first()?->id;

        $selectedChild = $children->firstWhere('id', $selectedStudentId);
        abort_unless($selectedChild, 403, 'The selected child is not linked to your account.');

        $currentYear = AcademicYear::current()->first();
        $section = $selectedChild->currentEnrollment?->classSection;

        $entries = collect();
        if ($currentYear && $section) {
            $entries = TimetableEntry::with(['subject', 'teacher'])
                ->forYear($currentYear->id)
                ->where('class_section_id', $section->id)
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get();
        }

        return view('parent.timetable.index', compact(
            'children', 'selectedChild', 'selectedStudentId', 'entries', 'currentYear', 'section'
        ));
    }
}
