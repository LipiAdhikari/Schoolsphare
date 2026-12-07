<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\ExamSubject;
use App\Models\Student;
use App\Models\TeachingAssignment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ExamController extends Controller
{
    /**
     * List examinations containing subject papers assigned to the authenticated teacher.
     */
    public function index(): View
    {
        $user = auth()->user();
        $currentYear = AcademicYear::current()->first();

        $assignments = TeachingAssignment::with(['classSection.schoolClass', 'subject'])
            ->where('teacher_id', $user->id)
            ->when($currentYear, fn ($q) => $q->where('academic_year_id', $currentYear->id))
            ->get();

        // Pairs of (class_id, subject_id) this teacher teaches
        $classSubjectPairs = $assignments->map(fn ($a) => [
            'class_id' => $a->classSection->class_id,
            'subject_id' => $a->subject_id,
        ])->unique()->values();

        $exams = Exam::with([
            'academicYear',
            'examSubjects.schoolClass',
            'examSubjects.subject',
            'examSubjects.results',
        ])
            ->when($currentYear, fn ($q) => $q->where('academic_year_id', $currentYear->id))
            ->where('status', '!=', 'draft')
            ->orderByDesc('start_date')
            ->get()
            ->map(function (Exam $exam) use ($classSubjectPairs) {
                $exam->setRelation(
                    'examSubjects',
                    $exam->examSubjects->filter(function (ExamSubject $paper) use ($classSubjectPairs) {
                        return $classSubjectPairs->contains(
                            fn ($pair) => $pair['class_id'] === $paper->class_id && $pair['subject_id'] === $paper->subject_id
                        );
                    })->values()
                );

                return $exam;
            })
            ->filter(fn (Exam $exam) => $exam->examSubjects->isNotEmpty())
            ->values();

        return view('teacher.exams.index', compact('exams', 'currentYear'));
    }

    /**
     * Show mark entry grid restricted strictly to sections the teacher is assigned for this subject.
     */
    public function marks(Exam $exam, ExamSubject $examSubject): View
    {
        abort_unless($examSubject->exam_id === $exam->id, 404);
        abort_if($exam->status === 'draft', 403, 'This examination is still in draft mode.');

        $assignedSections = $this->authorizedSectionsForPaper(auth()->id(), $exam, $examSubject);

        if ($assignedSections->isEmpty()) {
            abort(403, 'Unauthorized: You are not assigned to teach this subject for this class.');
        }

        $examSubject->load(['schoolClass', 'subject', 'results']);

        $enrollments = Enrollment::with('classSection')
            ->where('academic_year_id', $exam->academic_year_id)
            ->whereIn('class_section_id', $assignedSections->pluck('id'))
            ->where('status', 'enrolled')
            ->get()
            ->keyBy('student_id');

        $students = Student::whereIn('user_id', $enrollments->keys())
            ->orderBy('first_name')
            ->get();

        $existingResults = $examSubject->results->keyBy('student_id');
        $isLocked = $exam->isPublished();

        return view('teacher.exams.marks', compact(
            'exam',
            'examSubject',
            'assignedSections',
            'enrollments',
            'students',
            'existingResults',
            'isLocked'
        ));
    }

    /**
     * Save marks entered by an authorized teacher.
     */
    public function storeMarks(Request $request, Exam $exam, ExamSubject $examSubject): RedirectResponse
    {
        abort_unless($examSubject->exam_id === $exam->id, 404);
        abort_if($exam->status === 'draft', 403, 'Cannot enter marks while examination is in draft.');
        abort_if($exam->isPublished(), 403, 'Results are already published and locked from teacher edits.');

        $assignedSections = $this->authorizedSectionsForPaper(auth()->id(), $exam, $examSubject);

        if ($assignedSections->isEmpty()) {
            abort(403, 'Unauthorized: You are not assigned to enter marks for this subject.');
        }

        $maxMarks = (float) $examSubject->max_marks;

        $validated = $request->validate([
            'entries' => ['required', 'array', 'min:1'],
            'entries.*.student_id' => ['required', 'exists:students,id'],
            'entries.*.marks_obtained' => ['nullable', 'numeric', 'min:0', "max:{$maxMarks}"],
            'entries.*.is_absent' => ['nullable', 'boolean'],
            'entries.*.remarks' => ['nullable', 'string', 'max:255'],
        ]);

        // Restrict updates strictly to students enrolled in the teacher's assigned sections
        $enrolledUserIds = Enrollment::where('academic_year_id', $exam->academic_year_id)
            ->whereIn('class_section_id', $assignedSections->pluck('id'))
            ->where('status', 'enrolled')
            ->pluck('student_id');

        $allowedStudentIds = Student::whereIn('user_id', $enrolledUserIds)->pluck('id')->all();

        foreach ($validated['entries'] as $entry) {
            if (! in_array((int) $entry['student_id'], $allowedStudentIds, true)) {
                abort(403, 'Unauthorized: Student does not belong to your assigned class section.');
            }
        }

        $savedCount = DB::transaction(fn () => $examSubject->saveStudentMarks($validated['entries']));

        return redirect()->route('teacher.exams.marks', [$exam, $examSubject])
            ->with('success', "Saved marks for {$savedCount} student(s) in {$examSubject->subject->name}.");
    }

    /**
     * Retrieve class sections the teacher is authorized to grade for this exam paper.
     */
    protected function authorizedSectionsForPaper(int $teacherUserId, Exam $exam, ExamSubject $examSubject): Collection
    {
        return TeachingAssignment::with('classSection')
            ->where('teacher_id', $teacherUserId)
            ->where('academic_year_id', $exam->academic_year_id)
            ->where('subject_id', $examSubject->subject_id)
            ->whereHas('classSection', fn ($q) => $q->where('class_id', $examSubject->class_id))
            ->get()
            ->pluck('classSection')
            ->unique('id')
            ->values();
    }
}
