<?php

use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\AccountRequestController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\ExamController;
use App\Http\Controllers\Admin\FeeInvoiceController;
use App\Http\Controllers\Admin\FeeTypeController;
use App\Http\Controllers\Admin\GradingScaleController;
use App\Http\Controllers\Admin\GuardianController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\TeachingAssignmentController;
use App\Http\Controllers\Admin\TimetableController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public landing portal
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Authenticated primary dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'active'])
    ->name('dashboard');

// Administrator Routes (Protected with auth, active status, role:admin)
Route::middleware(['auth', 'active', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('account-requests', [AccountRequestController::class, 'index'])->name('account-requests.index');
    Route::patch('account-requests/{user}', [AccountRequestController::class, 'approve'])->name('account-requests.approve');
    Route::delete('account-requests/{user}', [AccountRequestController::class, 'reject'])->name('account-requests.reject');

    // Phase 4: Academic Structure
    Route::resource('academic-years', AcademicYearController::class)->only(['index', 'store']);
    Route::patch('academic-years/{academicYear}/set-current', [AcademicYearController::class, 'setCurrent'])->name('academic-years.set-current');

    Route::resource('classes', SchoolClassController::class)->only(['index', 'store']);
    Route::post('classes/{schoolClass}/sections', [SchoolClassController::class, 'storeSection'])->name('classes.sections.store');

    Route::resource('subjects', SubjectController::class)->only(['index', 'store']);
    Route::post('subjects/assign-class', [SubjectController::class, 'assignToClass'])->name('subjects.assign-class');

    Route::resource('teaching-assignments', TeachingAssignmentController::class)->only(['index', 'store', 'destroy']);

    Route::resource('enrollments', EnrollmentController::class)->only(['index', 'store']);

    // Phase 5: Student, Teacher, and Guardian Management
    Route::patch('students/{student}/toggle-status', [StudentController::class, 'toggleStatus'])->name('students.toggle-status');
    Route::resource('students', StudentController::class);

    Route::patch('teachers/{teacher}/toggle-status', [TeacherController::class, 'toggleStatus'])->name('teachers.toggle-status');
    Route::resource('teachers', TeacherController::class);

    Route::post('guardians/{guardian}/link-student', [GuardianController::class, 'linkStudent'])->name('guardians.link-student');
    Route::delete('guardians/{guardian}/students/{student}', [GuardianController::class, 'unlinkStudent'])->name('guardians.unlink-student');
    Route::resource('guardians', GuardianController::class);

    // Phase 6: Attendance Management
    Route::get('students/{student}/attendance', [AttendanceController::class, 'student'])->name('students.attendance');
    Route::resource('attendance', AttendanceController::class)->only(['index', 'create', 'store', 'show']);

    // Phase 7: Examinations, Grading Scales, and Results
    Route::resource('grading-scales', GradingScaleController::class)->only(['index', 'store', 'destroy']);
    Route::resource('exams', ExamController::class)->only(['index', 'store', 'show']);
    Route::post('exams/{exam}/subjects', [ExamController::class, 'addSubject'])->name('exams.subjects.store');
    Route::delete('exams/{exam}/subjects/{examSubject}', [ExamController::class, 'removeSubject'])->name('exams.subjects.destroy');
    Route::patch('exams/{exam}/status', [ExamController::class, 'updateStatus'])->name('exams.status');
    Route::get('exams/{exam}/subjects/{examSubject}/marks', [ExamController::class, 'marks'])->name('exams.marks');
    Route::post('exams/{exam}/subjects/{examSubject}/marks', [ExamController::class, 'storeMarks'])->name('exams.marks.store');
    Route::get('exams/{exam}/students/{student}/report-card', [ExamController::class, 'reportCard'])->name('exams.report-card');

    // Phase 8: Fees & Payments
    Route::resource('fee-types', FeeTypeController::class)->only(['index', 'store', 'destroy'])->parameters(['fee-types' => 'feeType']);
    Route::patch('invoices/{invoice}/cancel', [FeeInvoiceController::class, 'cancel'])->name('invoices.cancel');
    Route::post('invoices/{invoice}/items', [FeeInvoiceController::class, 'addItem'])->name('invoices.items.store');
    Route::resource('invoices', FeeInvoiceController::class)->only(['index', 'create', 'store', 'show']);
    Route::post('invoices/{invoice}/payments', [PaymentController::class, 'store'])->name('invoices.payments.store');
    Route::get('payments/{payment}/receipt', [PaymentController::class, 'receipt'])->name('payments.receipt');
    Route::patch('payments/{payment}/reverse', [PaymentController::class, 'reverse'])->name('payments.reverse');

    // Phase 9: Timetables & Announcements
    Route::get('timetables', [TimetableController::class, 'index'])->name('timetables.index');
    Route::post('timetables', [TimetableController::class, 'store'])->name('timetables.store');
    Route::delete('timetables/{timetableEntry}', [TimetableController::class, 'destroy'])->name('timetables.destroy');
    Route::patch('announcements/{announcement}/publish', [AnnouncementController::class, 'publish'])->name('announcements.publish');
    Route::resource('announcements', AnnouncementController::class)->only(['index', 'store', 'update', 'destroy']);

    // Phase 10: Reports, exports & audit trail
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('students', [ReportController::class, 'students'])->name('students');
        Route::get('students/export', [ReportController::class, 'exportStudents'])->name('students.export');
        Route::get('enrollments', [ReportController::class, 'enrollments'])->name('enrollments');
        Route::get('enrollments/export', [ReportController::class, 'exportEnrollments'])->name('enrollments.export');
        Route::get('attendance', [ReportController::class, 'attendance'])->name('attendance');
        Route::get('attendance/export', [ReportController::class, 'exportAttendance'])->name('attendance.export');
        Route::get('results', [ReportController::class, 'results'])->name('results');
        Route::get('results/export', [ReportController::class, 'exportResults'])->name('results.export');
        Route::get('fees', [ReportController::class, 'fees'])->name('fees');
        Route::get('fees/export', [ReportController::class, 'exportFees'])->name('fees.export');
        Route::get('outstanding', [ReportController::class, 'outstanding'])->name('outstanding');
        Route::get('outstanding/export', [ReportController::class, 'exportOutstanding'])->name('outstanding.export');
        Route::get('teacher-assignments', [ReportController::class, 'teacherAssignments'])->name('teacher-assignments');
        Route::get('teacher-assignments/export', [ReportController::class, 'exportTeacherAssignments'])->name('teacher-assignments.export');
    });
    Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
});

// Teacher Routes
Route::middleware(['auth', 'active', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('attendance', \App\Http\Controllers\Teacher\AttendanceController::class)->only(['index', 'create', 'store']);

    // Phase 7: Teacher Mark Entry
    Route::get('exams', [\App\Http\Controllers\Teacher\ExamController::class, 'index'])->name('exams.index');
    Route::get('exams/{exam}/subjects/{examSubject}/marks', [\App\Http\Controllers\Teacher\ExamController::class, 'marks'])->name('exams.marks');
    Route::post('exams/{exam}/subjects/{examSubject}/marks', [\App\Http\Controllers\Teacher\ExamController::class, 'storeMarks'])->name('exams.marks.store');

    // Phase 9: Teaching Timetable & Notices
    Route::get('timetable', [\App\Http\Controllers\Teacher\TimetableController::class, 'index'])->name('timetable.index');
    Route::get('announcements', [\App\Http\Controllers\Teacher\AnnouncementController::class, 'index'])->name('announcements.index');
});

// Student Routes
Route::middleware(['auth', 'active', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Phase 7: Published Student Results
    Route::get('results', [\App\Http\Controllers\Student\ResultController::class, 'index'])->name('results.index');
    Route::get('results/{exam}', [\App\Http\Controllers\Student\ResultController::class, 'show'])->name('results.show');

    // Phase 8: Fees & Receipts
    Route::get('fees', [\App\Http\Controllers\Student\FeeController::class, 'index'])->name('fees.index');
    Route::get('fees/payments/{payment}/receipt', [\App\Http\Controllers\Student\FeeController::class, 'receipt'])->name('fees.receipt');
    Route::get('fees/{invoice}', [\App\Http\Controllers\Student\FeeController::class, 'show'])->name('fees.show');

    // Phase 9: Timetable & Notices
    Route::get('timetable', [\App\Http\Controllers\Student\TimetableController::class, 'index'])->name('timetable.index');
    Route::get('announcements', [\App\Http\Controllers\Student\AnnouncementController::class, 'index'])->name('announcements.index');
});

// Parent Routes
Route::middleware(['auth', 'active', 'role:parent'])->prefix('parent')->name('parent.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Phase 7: Published Child Results
    Route::get('results', [\App\Http\Controllers\Parent\ResultController::class, 'index'])->name('results.index');
    Route::get('results/{exam}/students/{student}', [\App\Http\Controllers\Parent\ResultController::class, 'show'])->name('results.show');

    // Phase 8: Child Fees & Receipts
    Route::get('fees', [\App\Http\Controllers\Parent\FeeController::class, 'index'])->name('fees.index');
    Route::get('students/{student}/fees/{invoice}', [\App\Http\Controllers\Parent\FeeController::class, 'show'])->name('fees.show');
    Route::get('students/{student}/fees/payments/{payment}/receipt', [\App\Http\Controllers\Parent\FeeController::class, 'receipt'])->name('fees.receipt');

    // Phase 9: Child Timetable & Notices
    Route::get('timetable', [\App\Http\Controllers\Parent\TimetableController::class, 'index'])->name('timetable.index');
    Route::get('announcements', [\App\Http\Controllers\Parent\AnnouncementController::class, 'index'])->name('announcements.index');
});

// Authenticated user profile routes
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Authentication routes
require __DIR__.'/auth.php';
