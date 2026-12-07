<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\AttendanceSession;
use App\Models\ClassSection;
use App\Models\Enrollment;
use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\FeeInvoice;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\TeachingAssignment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Report hub with live headline metrics.
     */
    public function index(): View
    {
        $currentYear = AcademicYear::current()->first();

        $invoiceQuery = FeeInvoice::query()
            ->when($currentYear, fn ($query) => $query->where('academic_year_id', $currentYear->id))
            ->where('status', '!=', 'cancelled');

        $stats = [
            'students' => Student::active()->count(),
            'teachers' => Teacher::count(),
            'sections' => ClassSection::count(),
            'billed' => (float) (clone $invoiceQuery)->sum('total_amount'),
            'collected' => (float) (clone $invoiceQuery)->sum('paid_amount'),
            'outstanding' => (float) (clone $invoiceQuery)
                ->get(['total_amount', 'paid_amount'])
                ->sum(fn ($invoice) => max(0, (float) $invoice->total_amount - (float) $invoice->paid_amount)),
        ];

        return view('admin.reports.index', compact('stats', 'currentYear'));
    }

    /**
     * Student directory report.
     */
    public function students(Request $request): View
    {
        $rows = $this->studentsQuery($request)
            ->paginate(25)
            ->withQueryString()
            ->through(fn (Student $student) => $this->mapStudent($student));

        return $this->reportView(
            'Student Report',
            'Every student record with admission details and current class placement.',
            ['Admission No', 'Student Name', 'Gender', 'Class', 'Status', 'Admission Date'],
            $rows,
            route('admin.reports.students.export', $request->query()),
            'admin.reports.students'
        );
    }

    /**
     * Stream the student report as CSV.
     */
    public function exportStudents(Request $request): StreamedResponse
    {
        $rows = $this->studentsQuery($request)->lazy(500)->map(fn (Student $student) => $this->mapStudent($student));

        return $this->csv('students-report.csv', ['Admission No', 'Student Name', 'Gender', 'Class', 'Status', 'Admission Date'], $rows);
    }

    /**
     * Enrollment report.
     */
    public function enrollments(Request $request): View
    {
        $rows = $this->enrollmentsQuery($request)
            ->paginate(25)
            ->withQueryString()
            ->through(fn (Enrollment $enrollment) => $this->mapEnrollment($enrollment));

        return $this->reportView(
            'Enrollment Report',
            'Academic session placements across all classes and sections.',
            ['Student', 'Academic Year', 'Class Section', 'Roll Number', 'Status'],
            $rows,
            route('admin.reports.enrollments.export', $request->query()),
            'admin.reports.enrollments'
        );
    }

    /**
     * Stream the enrollment report as CSV.
     */
    public function exportEnrollments(Request $request): StreamedResponse
    {
        $rows = $this->enrollmentsQuery($request)->lazy(500)->map(fn (Enrollment $enrollment) => $this->mapEnrollment($enrollment));

        return $this->csv('enrollments-report.csv', ['Student', 'Academic Year', 'Class Section', 'Roll Number', 'Status'], $rows);
    }

    /**
     * Attendance session report.
     */
    public function attendance(Request $request): View
    {
        $rows = $this->attendanceQuery($request)
            ->paginate(25)
            ->withQueryString()
            ->through(fn (AttendanceSession $session) => $this->mapAttendance($session));

        return $this->reportView(
            'Attendance Report',
            'Daily and subject-wise attendance sessions with present and absent counts.',
            ['Date', 'Class Section', 'Type', 'Subject', 'Present', 'Absent', 'Late', 'Excused', 'Rate'],
            $rows,
            route('admin.reports.attendance.export', $request->query()),
            'admin.reports.attendance'
        );
    }

    /**
     * Stream the attendance report as CSV.
     */
    public function exportAttendance(Request $request): StreamedResponse
    {
        $rows = $this->attendanceQuery($request)->lazy(200)->map(fn (AttendanceSession $session) => $this->mapAttendance($session));

        return $this->csv('attendance-report.csv', ['Date', 'Class Section', 'Type', 'Subject', 'Present', 'Absent', 'Late', 'Excused', 'Rate'], $rows);
    }

    /**
     * Examination results report.
     */
    public function results(Request $request): View
    {
        $rows = $this->resultsQuery($request)
            ->paginate(25)
            ->withQueryString()
            ->through(fn (ExamResult $result) => $this->mapResult($result));

        return $this->reportView(
            'Results Report',
            'Recorded marks, grades, and pass status for scheduled examination papers.',
            ['Exam', 'Subject', 'Class', 'Student', 'Marks', 'Grade', 'Status'],
            $rows,
            route('admin.reports.results.export', $request->query()),
            'admin.reports.results'
        );
    }

    /**
     * Stream the results report as CSV.
     */
    public function exportResults(Request $request): StreamedResponse
    {
        $rows = $this->resultsQuery($request)->lazy(500)->map(fn (ExamResult $result) => $this->mapResult($result));

        return $this->csv('results-report.csv', ['Exam', 'Subject', 'Class', 'Student', 'Marks', 'Grade', 'Status'], $rows);
    }

    /**
     * Fee collection report.
     */
    public function fees(Request $request): View
    {
        $query = $this->feesQuery($request);

        $summary = [
            'billed' => (float) (clone $query)->sum('total_amount'),
            'collected' => (float) (clone $query)->sum('paid_amount'),
            'outstanding' => (float) (clone $query)
                ->get(['total_amount', 'paid_amount'])
                ->sum(fn ($invoice) => max(0, (float) $invoice->total_amount - (float) $invoice->paid_amount)),
        ];

        $rows = $query->paginate(25)->withQueryString()
            ->through(fn (FeeInvoice $invoice) => $this->mapInvoice($invoice));

        return $this->reportView(
            'Fee Collection Report',
            'Billed, collected, and outstanding amounts for the selected period.',
            ['Invoice', 'Student', 'Issue Date', 'Due Date', 'Total', 'Paid', 'Balance', 'Status'],
            $rows,
            route('admin.reports.fees.export', $request->query()),
            'admin.reports.fees',
            $summary
        );
    }

    /**
     * Stream the fee collection report as CSV.
     */
    public function exportFees(Request $request): StreamedResponse
    {
        $rows = $this->feesQuery($request)->lazy(500)->map(fn (FeeInvoice $invoice) => $this->mapInvoice($invoice));

        return $this->csv('fee-collection-report.csv', ['Invoice', 'Student', 'Issue Date', 'Due Date', 'Total', 'Paid', 'Balance', 'Status'], $rows);
    }

    /**
     * Outstanding fees report.
     */
    public function outstanding(Request $request): View
    {
        $query = $this->outstandingQuery($request);

        $summary = [
            'outstanding' => (float) (clone $query)
                ->get(['total_amount', 'paid_amount'])
                ->sum(fn ($invoice) => max(0, (float) $invoice->total_amount - (float) $invoice->paid_amount)),
            'count' => (clone $query)->count(),
        ];

        $rows = $query->orderBy('due_date')->paginate(25)->withQueryString()
            ->through(fn (FeeInvoice $invoice) => $this->mapInvoice($invoice));

        return $this->reportView(
            'Outstanding Fees Report',
            'Unpaid and partially paid invoices, oldest due date first.',
            ['Invoice', 'Student', 'Issue Date', 'Due Date', 'Total', 'Paid', 'Balance', 'Status'],
            $rows,
            route('admin.reports.outstanding.export', $request->query()),
            'admin.reports.outstanding',
            $summary
        );
    }

    /**
     * Stream the outstanding fees report as CSV.
     */
    public function exportOutstanding(Request $request): StreamedResponse
    {
        $rows = $this->outstandingQuery($request)->orderBy('due_date')->lazy(500)
            ->map(fn (FeeInvoice $invoice) => $this->mapInvoice($invoice));

        return $this->csv('outstanding-fees-report.csv', ['Invoice', 'Student', 'Issue Date', 'Due Date', 'Total', 'Paid', 'Balance', 'Status'], $rows);
    }

    /**
     * Teacher allocation report.
     */
    public function teacherAssignments(Request $request): View
    {
        $rows = $this->teacherAssignmentsQuery($request)
            ->paginate(25)
            ->withQueryString()
            ->through(fn (TeachingAssignment $assignment) => $this->mapAssignment($assignment));

        return $this->reportView(
            'Teacher Allocation Report',
            'Subjects, class sections, and teachers allocated for the academic year.',
            ['Teacher', 'Subject', 'Class Section', 'Academic Year'],
            $rows,
            route('admin.reports.teacher-assignments.export', $request->query()),
            'admin.reports.teacher-assignments'
        );
    }

    /**
     * Stream the teacher allocation report as CSV.
     */
    public function exportTeacherAssignments(Request $request): StreamedResponse
    {
        $rows = $this->teacherAssignmentsQuery($request)->lazy(500)
            ->map(fn (TeachingAssignment $assignment) => $this->mapAssignment($assignment));

        return $this->csv('teacher-allocations-report.csv', ['Teacher', 'Subject', 'Class Section', 'Academic Year'], $rows);
    }

    /**
     * Render the shared report table view.
     *
     * @param  array<int, string>  $headers
     */
    private function reportView(
        string $title,
        string $description,
        array $headers,
        $rows,
        string $exportRoute,
        string $reportKey,
        ?array $summary = null
    ): View {
        $currentYear = AcademicYear::current()->first();

        $filterData = [
            'classes' => SchoolClass::with('sections')->orderBy('numeric_level')->get(),
            'sections' => ClassSection::with('schoolClass')->orderBy('class_id')->get(),
            'academicYears' => AcademicYear::orderByDesc('start_date')->get(),
            'exams' => Exam::orderByDesc('start_date')->get(),
            'teachers' => Teacher::orderBy('first_name')->get(),
            'currentYear' => $currentYear,
        ];

        return view('admin.reports.table', array_merge($filterData, compact(
            'title', 'description', 'headers', 'rows', 'exportRoute', 'reportKey', 'summary'
        )));
    }

    /**
     * Build the student report query with filters.
     */
    private function studentsQuery(Request $request): Builder
    {
        return Student::with('currentEnrollment.classSection.schoolClass')
            ->search($request->input('search'))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->when($request->filled('class_section_id'), function (Builder $query) use ($request) {
                $query->whereHas('currentEnrollment', fn ($enrollment) => $enrollment
                    ->where('class_section_id', $request->input('class_section_id')));
            })
            ->orderBy('first_name');
    }

    /**
     * Build the enrollment report query with filters.
     */
    private function enrollmentsQuery(Request $request): Builder
    {
        return Enrollment::with(['studentProfile', 'academicYear', 'classSection.schoolClass'])
            ->when($request->filled('academic_year_id'), fn ($query) => $query->where('academic_year_id', $request->input('academic_year_id')))
            ->when($request->filled('class_section_id'), fn ($query) => $query->where('class_section_id', $request->input('class_section_id')))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->input('status')))
            ->orderByDesc('academic_year_id');
    }

    /**
     * Build the attendance report query with filters.
     */
    private function attendanceQuery(Request $request): Builder
    {
        return AttendanceSession::with(['classSection.schoolClass', 'subject', 'attendances'])
            ->when($request->filled('academic_year_id'), fn ($query) => $query->where('academic_year_id', $request->input('academic_year_id')))
            ->when($request->filled('class_section_id'), fn ($query) => $query->where('class_section_id', $request->input('class_section_id')))
            ->when($request->filled('from'), fn ($query) => $query->whereDate('attendance_date', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('attendance_date', '<=', $request->input('to')))
            ->orderByDesc('attendance_date');
    }

    /**
     * Build the results report query with filters.
     */
    private function resultsQuery(Request $request): Builder
    {
        return ExamResult::with(['student', 'examSubject.exam', 'examSubject.subject', 'examSubject.schoolClass'])
            ->when($request->filled('exam_id'), fn ($query) => $query->whereHas('examSubject', fn ($subject) => $subject->where('exam_id', $request->input('exam_id'))))
            ->when($request->filled('class_id'), fn ($query) => $query->whereHas('examSubject', fn ($subject) => $subject->where('class_id', $request->input('class_id'))))
            ->orderByDesc('id');
    }

    /**
     * Build the fee collection query with filters.
     */
    private function feesQuery(Request $request): Builder
    {
        return FeeInvoice::with(['student', 'academicYear'])
            ->when($request->filled('academic_year_id'), fn ($query) => $query->where('academic_year_id', $request->input('academic_year_id')))
            ->when($request->filled('from'), fn ($query) => $query->whereDate('issue_date', '>=', $request->input('from')))
            ->when($request->filled('to'), fn ($query) => $query->whereDate('issue_date', '<=', $request->input('to')))
            ->when($request->filled('status'), function (Builder $query) use ($request) {
                $status = $request->input('status');
                if ($status === 'outstanding') {
                    $query->outstanding();
                } elseif ($status === 'overdue') {
                    $query->overdue();
                } else {
                    $query->where('status', $status);
                }
            })
            ->orderByDesc('issue_date');
    }

    /**
     * Build the outstanding invoices query with filters.
     */
    private function outstandingQuery(Request $request): Builder
    {
        return FeeInvoice::with(['student', 'academicYear'])
            ->outstanding()
            ->when($request->filled('academic_year_id'), fn ($query) => $query->where('academic_year_id', $request->input('academic_year_id')))
            ->when($request->filled('class_section_id'), function (Builder $query) use ($request) {
                $query->whereHas('student.currentEnrollment', fn ($enrollment) => $enrollment
                    ->where('class_section_id', $request->input('class_section_id')));
            });
    }

    /**
     * Build the teacher allocation query with filters.
     */
    private function teacherAssignmentsQuery(Request $request): Builder
    {
        return TeachingAssignment::with(['teacher', 'subject', 'classSection.schoolClass', 'academicYear'])
            ->when($request->filled('academic_year_id'), fn ($query) => $query->where('academic_year_id', $request->input('academic_year_id')))
            ->when($request->filled('teacher_id'), fn ($query) => $query->where('teacher_id', $request->input('teacher_id')))
            ->when($request->filled('class_section_id'), fn ($query) => $query->where('class_section_id', $request->input('class_section_id')))
            ->orderBy('teacher_id');
    }

    /** @return array<int, string> */
    private function mapStudent(Student $student): array
    {
        return [
            $student->admission_number,
            $student->full_name,
            ucfirst((string) $student->gender),
            $student->currentEnrollment?->classSection?->full_name ?? 'Unplaced',
            ucfirst((string) $student->status),
            $student->admission_date?->format('Y-m-d') ?? '',
        ];
    }

    /** @return array<int, string> */
    private function mapEnrollment(Enrollment $enrollment): array
    {
        return [
            $enrollment->studentProfile?->full_name ?? $enrollment->student?->name ?? 'Unknown',
            $enrollment->academicYear?->name ?? '',
            $enrollment->classSection?->full_name ?? '',
            $enrollment->roll_number ?? '',
            ucfirst((string) $enrollment->status),
        ];
    }

    /** @return array<int, string> */
    private function mapAttendance(AttendanceSession $session): array
    {
        $marked = $session->attendances->count();
        $present = $session->attendances->where('status', 'present')->count();
        $absent = $session->attendances->where('status', 'absent')->count();
        $late = $session->attendances->where('status', 'late')->count();
        $excused = $session->attendances->where('status', 'excused')->count();
        $rate = $marked > 0 ? round((($present + $late) / $marked) * 100, 1) : 0;

        return [
            $session->attendance_date?->format('Y-m-d') ?? '',
            $session->classSection?->full_name ?? '',
            ucfirst(str_replace('_', ' ', (string) $session->type)),
            $session->subject?->name ?? '—',
            (string) $present,
            (string) $absent,
            (string) $late,
            (string) $excused,
            $rate . '%',
        ];
    }

    /** @return array<int, string> */
    private function mapResult(ExamResult $result): array
    {
        return [
            $result->examSubject?->exam?->name ?? '',
            $result->examSubject?->subject?->name ?? '',
            $result->examSubject?->schoolClass?->name ?? '',
            $result->student?->full_name ?? '',
            $result->is_absent ? 'Absent' : (string) $result->marks_obtained,
            (string) ($result->grade ?? ''),
            $result->isPassed() ? 'Passed' : 'Failed',
        ];
    }

    /** @return array<int, string> */
    private function mapInvoice(FeeInvoice $invoice): array
    {
        return [
            $invoice->invoice_number,
            $invoice->student?->full_name ?? '',
            $invoice->issue_date?->format('Y-m-d') ?? '',
            $invoice->due_date?->format('Y-m-d') ?? '',
            number_format((float) $invoice->total_amount, 2, '.', ''),
            number_format((float) $invoice->paid_amount, 2, '.', ''),
            number_format($invoice->balance, 2, '.', ''),
            ucfirst(str_replace('_', ' ', (string) $invoice->status)),
        ];
    }

    /** @return array<int, string> */
    private function mapAssignment(TeachingAssignment $assignment): array
    {
        return [
            $assignment->teacher?->name ?? '',
            $assignment->subject?->name ?? '',
            $assignment->classSection?->full_name ?? '',
            $assignment->academicYear?->name ?? '',
        ];
    }

    /**
     * Stream rows as a UTF-8 CSV download.
     *
     * @param  array<int, string>  $headers
     */
    private function csv(string $filename, array $headers, iterable $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, $headers);

            foreach ($rows as $row) {
                fputcsv($output, $row);
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
