<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Student;
use Illuminate\View\View;

class ResultController extends Controller
{
    /**
     * Display published exam results for children linked to the authenticated guardian.
     */
    public function index(): View
    {
        $guardian = auth()->user()->guardianProfile;
        $children = $guardian ? $guardian->students()->with('currentEnrollment.classSection.schoolClass')->get() : collect();
        $publishedExams = Exam::published()->with('academicYear')->orderByDesc('start_date')->get();

        return view('parent.results.index', compact('guardian', 'children', 'publishedExams'));
    }

    /**
     * Display an authorized child's report card for a published examination.
     */
    public function show(Exam $exam, Student $student): View
    {
        abort_unless($exam->isPublished(), 403, 'Results for this examination have not been published yet.');

        $guardian = auth()->user()->guardianProfile;
        abort_if(! $guardian, 403, 'No guardian profile is linked to your account.');

        $isAuthorizedChild = $guardian->students()->where('students.id', $student->id)->exists();
        abort_unless($isAuthorizedChild, 403, 'Unauthorized: You may only view report cards for your linked children.');

        $reportCard = $exam->buildReportCardForStudent($student);

        return view('parent.results.show', [
            'exam' => $exam,
            'student' => $student,
            'reportCard' => $reportCard,
        ]);
    }
}
