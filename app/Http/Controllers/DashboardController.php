<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\AttendanceSession;
use App\Models\ClassSection;
use App\Models\Exam;
use App\Models\FeeInvoice;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\TimetableEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the appropriate role-based dashboard using live records only.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $currentYear = AcademicYear::current()->first();

        return match ($user->role) {
            'admin' => $this->adminDashboard($user, $currentYear),
            'teacher' => $this->teacherDashboard($user, $currentYear),
            'student' => $this->studentDashboard($user, $currentYear),
            'parent' => $this->parentDashboard($user, $currentYear),
            default => view('dashboard', ['user' => $user, 'role' => $user->role]),
        };
    }

    /**
     * Administrative overview with live school-wide metrics.
     */
    private function adminDashboard($user, ?AcademicYear $currentYear): View
    {
        $todaySessions = AttendanceSession::with(['classSection.schoolClass', 'attendances'])
            ->whereDate('attendance_date', now()->toDateString())
            ->get();

        $marked = $todaySessions->flatMap->attendances;
        $present = $marked->whereIn('status', ['present', 'late'])->count();
        $attendanceRate = $marked->count() > 0 ? round(($present / $marked->count()) * 100, 1) : null;

        $invoiceQuery = FeeInvoice::query()
            ->when($currentYear, fn ($query) => $query->where('academic_year_id', $currentYear->id))
            ->where('status', '!=', 'cancelled');

        $invoices = (clone $invoiceQuery)->get(['total_amount', 'paid_amount']);

        $feeStats = [
            'collected' => (float) $invoices->sum(fn ($invoice) => (float) $invoice->paid_amount),
            'outstanding' => (float) $invoices->sum(fn ($invoice) => max(0, (float) $invoice->total_amount - (float) $invoice->paid_amount)),
            'outstanding_count' => (clone $invoiceQuery)->outstanding()->count(),
        ];

        $upcomingExams = Exam::with('academicYear')
            ->whereIn('status', ['scheduled', 'ongoing'])
            ->whereDate('start_date', '>=', now()->toDateString())
            ->orderBy('start_date')
            ->take(4)
            ->get();

        $announcements = Announcement::with('publisher')
            ->published()
            ->visibleTo('admin')
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        $stats = [
            'students' => Student::active()->count(),
            'teachers' => Teacher::count(),
            'sections' => ClassSection::count(),
            'attendance_rate' => $attendanceRate,
            'present_today' => $present,
            'marked_today' => $marked->count(),
            'fee_stats' => $feeStats,
        ];

        return view('dashboard.admin', compact(
            'user', 'currentYear', 'stats', 'todaySessions', 'upcomingExams', 'announcements'
        ));
    }

    /**
     * Teacher workspace with today's lessons and notices.
     */
    private function teacherDashboard($user, ?AcademicYear $currentYear): View
    {
        $entries = collect();
        if ($currentYear) {
            $entries = TimetableEntry::with(['classSection.schoolClass', 'subject'])
                ->forYear($currentYear->id)
                ->where('teacher_id', $user->id)
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get();
        }

        $todayEntries = $entries->where('day_of_week', now()->dayOfWeekIso);

        $announcements = Announcement::with('publisher')
            ->published()
            ->visibleTo('teacher')
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        return view('dashboard.teacher', compact('user', 'currentYear', 'entries', 'todayEntries', 'announcements'));
    }

    /**
     * Student portal with timetable, fees, and notices.
     */
    private function studentDashboard($user, ?AcademicYear $currentYear): View
    {
        $student = $user->studentProfile;
        $section = $student?->currentEnrollment?->classSection;

        $entries = collect();
        if ($student && $currentYear && $section) {
            $entries = TimetableEntry::with(['subject', 'teacher'])
                ->forYear($currentYear->id)
                ->where('class_section_id', $section->id)
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get();
        }

        $todayEntries = $entries->where('day_of_week', now()->dayOfWeekIso);

        $attendanceQuery = $student ? $student->attendances() : null;
        $totalMarked = $attendanceQuery?->count() ?? 0;
        $present = $attendanceQuery ? $student->attendances()->whereIn('status', ['present', 'late'])->count() : 0;
        $attendanceRate = $totalMarked > 0 ? round(($present / $totalMarked) * 100, 1) : null;

        $feeStats = $student ? $this->feeSummary([$student->id]) : $this->feeSummary([]);

        $announcements = Announcement::with('publisher')
            ->published()
            ->visibleTo('student')
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        return view('dashboard.student', compact(
            'user', 'currentYear', 'student', 'section', 'entries', 'todayEntries', 'attendanceRate',
            'totalMarked', 'feeStats', 'announcements'
        ));
    }

    /**
     * Guardian portal with children, fees, and notices.
     */
    private function parentDashboard($user, ?AcademicYear $currentYear): View
    {
        $guardian = $user->guardianProfile;
        $children = $guardian
            ? $guardian->students()->with('currentEnrollment.classSection.schoolClass')->get()
            : collect();

        $feeStats = $this->feeSummary($children->pluck('id')->all());

        $announcements = Announcement::with('publisher')
            ->published()
            ->visibleTo('parent')
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        return view('dashboard.parent', compact('user', 'guardian', 'children', 'feeStats', 'announcements', 'currentYear'));
    }

    /**
     * Compute billed, paid, and outstanding totals for a set of students.
     *
     * @param  array<int, int>  $studentIds
     * @return array{billed: float, paid: float, outstanding: float}
     */
    private function feeSummary(array $studentIds): array
    {
        if (empty($studentIds)) {
            return ['billed' => 0.0, 'paid' => 0.0, 'outstanding' => 0.0];
        }

        $invoices = FeeInvoice::whereIn('student_id', $studentIds)
            ->where('status', '!=', 'cancelled')
            ->get(['total_amount', 'paid_amount']);

        return [
            'billed' => (float) $invoices->sum(fn ($invoice) => (float) $invoice->total_amount),
            'paid' => (float) $invoices->sum(fn ($invoice) => (float) $invoice->paid_amount),
            'outstanding' => (float) $invoices->sum(fn ($invoice) => max(0, (float) $invoice->total_amount - (float) $invoice->paid_amount)),
        ];
    }
}
