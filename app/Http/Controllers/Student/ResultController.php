<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use Illuminate\View\View;

class ResultController extends Controller
{
    /**
     * Display published examination results available to the authenticated student.
     */
    public function index(): View
    {
        $student = auth()->user()->studentProfile;

        $exams = collect();
        if ($student) {
            $exams = Exam::published()
                ->with('academicYear')
                ->whereHas('examSubjects.results', fn ($q) => $q->where('student_id', $student->id))
                ->orderByDesc('start_date')
                ->get();
        }

        return view('student.results.index', compact('student', 'exams'));
    }

    /**
     * Display the student's own report card for a published examination.
     */
    public function show(Exam $exam): View
    {
        abort_unless($exam->isPublished(), 403, 'Results for this examination have not been published yet.');

        $student = auth()->user()->studentProfile;
        abort_if(! $student, 404, 'No student profile is linked to your account.');

        $reportCard = $exam->buildReportCardForStudent($student);

        return view('student.results.show', [
            'exam' => $exam,
            'student' => $student,
            'reportCard' => $reportCard,
        ]);
    }
}
