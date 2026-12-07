<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ClassSection;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\ExamSubject;
use App\Models\GradingScale;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ExamController extends Controller
{
    /**
     * Display examinations list and filters.
     */
    public function index(Request $request): View
    {
        $academicYears = AcademicYear::orderByDesc('start_date')->get();
        $currentYear = AcademicYear::current()->first() ?? $academicYears->first();

        $query = Exam::with(['academicYear', 'examSubjects']);

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        } elseif ($currentYear) {
            $query->where('academic_year_id', $currentYear->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $exams = $query->orderByDesc('start_date')->paginate(15)->withQueryString();
        $gradingCount = GradingScale::count();

        return view('admin.exams.index', compact('exams', 'academicYears', 'currentYear', 'gradingCount'));
    }

    /**
     * Store a newly created examination.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'name' => ['required', 'string', 'max:150'],
            'term' => ['required', 'string', 'max:50'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:draft,scheduled,ongoing,completed'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $exam = Exam::create($validated);

        return redirect()->route('admin.exams.show', $exam)
            ->with('success', "Examination '{$exam->name}' created. Now schedule subject papers and mark thresholds.");
    }

    /**
     * Display examination schedule, subject papers, and student result summary access.
     */
    public function show(Exam $exam, Request $request): View
    {
        $exam->load([
            'academicYear',
            'examSubjects.schoolClass',
            'examSubjects.subject',
            'examSubjects.results',
        ]);

        $classes = SchoolClass::with('sections')->orderBy('numeric_level')->get();
        $subjects = Subject::orderBy('name')->get();

        // Load enrolled students for quick report card lookup
        $selectedClassId = $request->input('class_id');
        $enrolledStudents = collect();

        if ($exam->examSubjects->isNotEmpty()) {
            $classIds = $selectedClassId
                ? [(int) $selectedClassId]
                : $exam->examSubjects->pluck('class_id')->unique()->toArray();

            $sectionIds = ClassSection::whereIn('class_id', $classIds)->pluck('id');
            $studentUserIds = Enrollment::where('academic_year_id', $exam->academic_year_id)
                ->whereIn('class_section_id', $sectionIds)
                ->pluck('student_id');

            $enrolledStudents = Student::with(['currentEnrollment.classSection.schoolClass'])
                ->whereIn('user_id', $studentUserIds)
                ->orderBy('first_name')
                ->get();
        }

        return view('admin.exams.show', compact('exam', 'classes', 'subjects', 'enrolledStudents', 'selectedClassId'));
    }

    /**
     * Attach a subject assessment paper to the examination.
     */
    public function addSubject(Request $request, Exam $exam): RedirectResponse
    {
        $validated = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'max_marks' => ['required', 'numeric', 'min:1', 'max:1000'],
            'pass_marks' => ['required', 'numeric', 'min:0', 'lte:max_marks'],
            'exam_date' => ['nullable', 'date'],
            'start_time' => ['nullable', 'date_format:H:i'],
            'end_time' => ['nullable', 'date_format:H:i', 'after:start_time'],
        ]);

        $exists = ExamSubject::where('exam_id', $exam->id)
            ->where('class_id', $validated['class_id'])
            ->where('subject_id', $validated['subject_id'])
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['subject_id' => 'This subject paper is already scheduled for the selected class in this exam.']);
        }

        ExamSubject::create(array_merge($validated, ['exam_id' => $exam->id]));

        return redirect()->route('admin.exams.show', $exam)
            ->with('success', 'Subject paper added to examination schedule.');
    }

    /**
     * Remove a subject assessment paper from the examination.
     */
    public function removeSubject(Exam $exam, ExamSubject $examSubject): RedirectResponse
    {
        abort_unless($examSubject->exam_id === $exam->id, 404);

        if ($examSubject->results()->exists()) {
            return redirect()->back()
                ->with('error', 'Cannot remove a subject paper that already has student marks recorded.');
        }

        $examSubject->delete();

        return redirect()->route('admin.exams.show', $exam)
            ->with('success', 'Subject paper removed from examination.');
    }

    /**
     * Update examination workflow status (draft, scheduled, ongoing, completed, published).
     */
    public function updateStatus(Request $request, Exam $exam): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:draft,scheduled,ongoing,completed,published'],
        ]);

        if ($validated['status'] === 'published' && $exam->examSubjects()->count() === 0) {
            return redirect()->back()
                ->with('error', 'Cannot publish an examination without at least one subject assessment.');
        }

        $exam->update(['status' => $validated['status']]);

        $label = ucfirst($validated['status']);

        return redirect()->route('admin.exams.show', $exam)
            ->with('success', "Examination '{$exam->name}' status updated to {$label}.");
    }

    /**
     * Show mark entry grid for a specific exam subject paper.
     */
    public function marks(Exam $exam, ExamSubject $examSubject, Request $request): View
    {
        abort_unless($examSubject->exam_id === $exam->id, 404);

        $examSubject->load(['schoolClass.sections', 'subject', 'results']);

        $sections = $examSubject->schoolClass->sections;
        $selectedSectionId = $request->input('class_section_id');

        $targetSectionIds = $selectedSectionId
            ? $sections->where('id', (int) $selectedSectionId)->pluck('id')
            : $sections->pluck('id');

        $enrollments = Enrollment::with(['classSection'])
            ->where('academic_year_id', $exam->academic_year_id)
            ->whereIn('class_section_id', $targetSectionIds)
            ->where('status', 'enrolled')
            ->get()
            ->keyBy('student_id');

        $students = Student::whereIn('user_id', $enrollments->keys())
            ->orderBy('first_name')
            ->get();

        $existingResults = $examSubject->results->keyBy('student_id');

        return view('admin.exams.marks', compact(
            'exam',
            'examSubject',
            'sections',
            'selectedSectionId',
            'enrollments',
            'students',
            'existingResults'
        ));
    }

    /**
     * Validate and save student marks for an exam subject paper.
     */
    public function storeMarks(Request $request, Exam $exam, ExamSubject $examSubject): RedirectResponse
    {
        abort_unless($examSubject->exam_id === $exam->id, 404);

        $maxMarks = (float) $examSubject->max_marks;

        $validated = $request->validate([
            'entries' => ['required', 'array', 'min:1'],
            'entries.*.student_id' => ['required', 'exists:students,id'],
            'entries.*.marks_obtained' => ['nullable', 'numeric', 'min:0', "max:{$maxMarks}"],
            'entries.*.is_absent' => ['nullable', 'boolean'],
            'entries.*.remarks' => ['nullable', 'string', 'max:255'],
        ]);

        // Ensure every submitted student belongs to this exam's class & academic year
        $sectionIds = ClassSection::where('class_id', $examSubject->class_id)->pluck('id');
        $enrolledUserIds = Enrollment::where('academic_year_id', $exam->academic_year_id)
            ->whereIn('class_section_id', $sectionIds)
            ->pluck('student_id');

        $validStudentIds = Student::whereIn('user_id', $enrolledUserIds)->pluck('id')->all();

        foreach ($validated['entries'] as $entry) {
            if (! in_array((int) $entry['student_id'], $validStudentIds, true)) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['entries' => 'One or more students are not enrolled in this class for this academic year.']);
            }
        }

        $savedCount = DB::transaction(fn () => $examSubject->saveStudentMarks($validated['entries']));

        return redirect()->route('admin.exams.marks', [$exam, $examSubject])
            ->with('success', "Saved marks for {$savedCount} student(s) in {$examSubject->subject->name}.");
    }

    /**
     * Display a printable student report card for this exam.
     */
    public function reportCard(Exam $exam, Student $student): View
    {
        $reportCard = $exam->buildReportCardForStudent($student);

        return view('admin.exams.report-card', [
            'exam' => $exam,
            'student' => $student,
            'reportCard' => $reportCard,
        ]);
    }
}
