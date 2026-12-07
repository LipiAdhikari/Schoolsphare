<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\AuditLog;
use App\Models\ClassSection;
use App\Models\TeachingAssignment;
use App\Models\TimetableEntry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TimetableController extends Controller
{
    /**
     * Display the weekly timetable and the lesson scheduling form.
     */
    public function index(Request $request): View
    {
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        $currentYear = AcademicYear::current()->first() ?? $academicYears->first();

        if ($request->filled('academic_year_id')) {
            $currentYear = $academicYears->firstWhere('id', (int) $request->input('academic_year_id')) ?? $currentYear;
        }

        $sections = ClassSection::with('schoolClass')->orderBy('class_id')->orderBy('name')->get();

        $selectedSectionId = $request->filled('class_section_id')
            ? (int) $request->input('class_section_id')
            : $sections->first()?->id;

        $entries = collect();
        $assignments = collect();

        if ($currentYear) {
            $entries = TimetableEntry::with(['subject', 'teacher'])
                ->forYear($currentYear->id)
                ->when($selectedSectionId, fn ($query) => $query->where('class_section_id', $selectedSectionId))
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get();

            $assignments = TeachingAssignment::with(['classSection.schoolClass', 'subject', 'teacher'])
                ->where('academic_year_id', $currentYear->id)
                ->get()
                ->sortBy(fn ($assignment) => $assignment->classSection?->full_name . ' ' . $assignment->subject?->name);
        }

        return view('admin.timetables.index', compact(
            'academicYears',
            'currentYear',
            'sections',
            'selectedSectionId',
            'entries',
            'assignments'
        ));
    }

    /**
     * Store a new lesson after checking teacher and section conflicts.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'teaching_assignment_id' => ['required', 'exists:teaching_assignments,id'],
            'day_of_week' => ['required', 'integer', 'between:1,7'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room_number' => ['nullable', 'string', 'max:50'],
        ]);

        $assignment = TeachingAssignment::findOrFail($validated['teaching_assignment_id']);

        if ((int) $assignment->academic_year_id !== (int) $validated['academic_year_id']) {
            throw ValidationException::withMessages([
                'teaching_assignment_id' => 'The selected allocation does not belong to the chosen academic year.',
            ]);
        }

        $startTime = $this->normalizeTime($validated['start_time']);
        $endTime = $this->normalizeTime($validated['end_time']);

        $this->assertNoConflict(
            (int) $validated['academic_year_id'],
            (int) $assignment->class_section_id,
            (int) $assignment->teacher_id,
            (int) $validated['day_of_week'],
            $startTime,
            $endTime
        );

        $entry = DB::transaction(function () use ($validated, $assignment, $startTime, $endTime) {
            $entry = TimetableEntry::create([
                'academic_year_id' => $validated['academic_year_id'],
                'class_section_id' => $assignment->class_section_id,
                'subject_id' => $assignment->subject_id,
                'teacher_id' => $assignment->teacher_id,
                'day_of_week' => $validated['day_of_week'],
                'start_time' => $startTime,
                'end_time' => $endTime,
                'room_number' => $validated['room_number'] ?? null,
            ]);

            AuditLog::record('created', $entry, null, $entry->only([
                'academic_year_id', 'class_section_id', 'subject_id', 'teacher_id',
                'day_of_week', 'start_time', 'end_time', 'room_number',
            ]));

            return $entry;
        });

        return redirect()->route('admin.timetables.index', [
            'academic_year_id' => $entry->academic_year_id,
            'class_section_id' => $entry->class_section_id,
        ])->with('success', 'Lesson added to the timetable.');
    }

    /**
     * Remove a lesson from the timetable.
     */
    public function destroy(TimetableEntry $timetableEntry): RedirectResponse
    {
        $context = [
            'academic_year_id' => $timetableEntry->academic_year_id,
            'class_section_id' => $timetableEntry->class_section_id,
        ];

        DB::transaction(function () use ($timetableEntry) {
            AuditLog::record('deleted', $timetableEntry, $timetableEntry->only([
                'academic_year_id', 'class_section_id', 'subject_id', 'teacher_id',
                'day_of_week', 'start_time', 'end_time', 'room_number',
            ]));

            $timetableEntry->delete();
        });

        return redirect()->route('admin.timetables.index', $context)
            ->with('success', 'Lesson removed from the timetable.');
    }

    /**
     * Reject overlapping lessons for the same section or the same teacher.
     */
    private function assertNoConflict(
        int $academicYearId,
        int $classSectionId,
        int $teacherId,
        int $dayOfWeek,
        string $startTime,
        string $endTime
    ): void {
        $sectionConflict = TimetableEntry::forYear($academicYearId)
            ->where('class_section_id', $classSectionId)
            ->overlapping($dayOfWeek, $startTime, $endTime)
            ->exists();

        if ($sectionConflict) {
            throw ValidationException::withMessages([
                'start_time' => 'This class section already has a lesson during the selected time.',
            ]);
        }

        $teacherConflict = TimetableEntry::forYear($academicYearId)
            ->where('teacher_id', $teacherId)
            ->overlapping($dayOfWeek, $startTime, $endTime)
            ->exists();

        if ($teacherConflict) {
            throw ValidationException::withMessages([
                'start_time' => 'The selected teacher is already scheduled elsewhere during this time.',
            ]);
        }
    }

    /**
     * Convert "HH:MM" input into a full "HH:MM:SS" database time value.
     */
    private function normalizeTime(string $time): string
    {
        return strlen($time) === 5 ? $time . ':00' : $time;
    }
}
