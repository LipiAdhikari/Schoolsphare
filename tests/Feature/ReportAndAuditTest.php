<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\Announcement;
use App\Models\AuditLog;
use App\Models\ClassSection;
use App\Models\Enrollment;
use App\Models\FeeInvoice;
use App\Models\FeeType;
use App\Models\Guardian;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportAndAuditTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $teacher;
    protected User $studentUser;
    protected User $parentUser;
    protected AcademicYear $year;
    protected Student $student;
    protected FeeInvoice $invoice;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->teacher = User::factory()->teacher()->create();
        $this->studentUser = User::factory()->create(['role' => 'student']);
        $this->parentUser = User::factory()->parent()->create();

        $this->year = AcademicYear::create([
            'name' => '2026-2027',
            'start_date' => '2026-04-01',
            'end_date' => '2027-03-31',
            'is_current' => true,
            'status' => 'active',
        ]);

        $class = SchoolClass::create(['name' => 'Grade 10', 'numeric_level' => 10]);
        $section = ClassSection::create(['class_id' => $class->id, 'name' => 'Section A', 'capacity' => 35]);
        $subject = Subject::create(['name' => 'Mathematics', 'code' => 'MTH-101', 'type' => 'theory']);

        TeachingAssignment::create([
            'academic_year_id' => $this->year->id,
            'teacher_id' => $this->teacher->id,
            'class_section_id' => $section->id,
            'subject_id' => $subject->id,
        ]);

        $this->student = Student::create([
            'user_id' => $this->studentUser->id,
            'admission_number' => 'STU-REP-01',
            'first_name' => 'Alexander',
            'last_name' => 'Hayes',
            'gender' => 'male',
            'date_of_birth' => '2010-05-14',
            'admission_date' => '2026-04-01',
            'status' => 'active',
        ]);

        Enrollment::create([
            'student_id' => $this->studentUser->id,
            'academic_year_id' => $this->year->id,
            'class_section_id' => $section->id,
            'roll_number' => '10A-01',
            'status' => 'enrolled',
        ]);

        $guardian = Guardian::create([
            'user_id' => $this->parentUser->id,
            'first_name' => 'Marcus',
            'last_name' => 'Hayes',
            'relationship' => 'Father',
            'phone' => '+1-555-0100',
        ]);
        $this->student->guardians()->attach($guardian->id, ['relation_type' => 'father', 'is_primary' => true]);

        $feeType = FeeType::create(['name' => 'Tuition Fee', 'code' => 'TUITION', 'is_active' => true]);

        $this->invoice = FeeInvoice::create([
            'invoice_number' => 'INV-REPORT-0001',
            'student_id' => $this->student->id,
            'academic_year_id' => $this->year->id,
            'issue_date' => '2026-04-01',
            'due_date' => '2026-04-30',
            'total_amount' => 1000.00,
            'paid_amount' => 400.00,
            'status' => 'partially_paid',
        ]);

        $this->invoice->items()->create([
            'fee_type_id' => $feeType->id,
            'description' => 'Term tuition',
            'amount' => 1000.00,
        ]);
    }

    public function test_admin_can_view_every_report_and_the_audit_trail(): void
    {
        $routes = [
            '/admin/reports',
            '/admin/reports/students',
            '/admin/reports/enrollments',
            '/admin/reports/attendance',
            '/admin/reports/results',
            '/admin/reports/fees',
            '/admin/reports/outstanding',
            '/admin/reports/teacher-assignments',
            '/admin/audit-logs',
        ];

        foreach ($routes as $route) {
            $this->actingAs($this->admin)->get($route)->assertOk();
        }

        $students = $this->actingAs($this->admin)->get('/admin/reports/students');
        $students->assertSee('STU-REP-01');
        $students->assertSee('Alexander Hayes');

        $fees = $this->actingAs($this->admin)->get('/admin/reports/fees');
        $fees->assertSee('INV-REPORT-0001');

        $outstanding = $this->actingAs($this->admin)->get('/admin/reports/outstanding');
        $outstanding->assertSee('INV-REPORT-0001');
    }

    public function test_non_admin_roles_cannot_access_reports_exports_or_audit_logs(): void
    {
        $routes = [
            '/admin/reports',
            '/admin/reports/students',
            '/admin/reports/students/export',
            '/admin/reports/fees/export',
            '/admin/reports/teacher-assignments/export',
            '/admin/audit-logs',
        ];

        foreach ([$this->teacher, $this->studentUser, $this->parentUser] as $user) {
            foreach ($routes as $route) {
                $this->actingAs($user)->get($route)->assertStatus(403);
            }
        }
    }

    public function test_csv_exports_stream_the_filtered_rows_with_headers(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/reports/students/export');

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $disposition = $response->headers->get('content-disposition');
        $this->assertStringContainsString('students-report.csv', (string) $disposition);

        $content = $response->streamedContent();
        $this->assertStringContainsString('Admission No', $content);
        $this->assertStringContainsString('STU-REP-01', $content);

        // Filtered export only includes matching rows.
        $filtered = $this->actingAs($this->admin)->get('/admin/reports/students/export?search=NoSuchStudent');
        $filtered->assertOk();
        $this->assertStringNotContainsString('STU-REP-01', $filtered->streamedContent());
    }

    public function test_all_report_exports_respond_successfully(): void
    {
        $exports = [
            '/admin/reports/students/export',
            '/admin/reports/enrollments/export',
            '/admin/reports/attendance/export',
            '/admin/reports/results/export',
            '/admin/reports/fees/export',
            '/admin/reports/outstanding/export',
            '/admin/reports/teacher-assignments/export',
        ];

        foreach ($exports as $export) {
            $this->actingAs($this->admin)->get($export)->assertOk();
        }
    }

    public function test_audit_trail_lists_and_filters_recorded_actions(): void
    {
        // Generate genuine audit entries via the fee payment endpoint.
        $this->actingAs($this->admin)->post("/admin/invoices/{$this->invoice->id}/payments", [
            'amount' => 100.00,
            'payment_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ])->assertRedirect();

        $this->assertDatabaseHas('audit_logs', ['action' => 'payment_recorded']);

        $view = $this->actingAs($this->admin)->get('/admin/audit-logs');
        $view->assertOk();
        $view->assertSee('Payment recorded');
        $view->assertSee($this->admin->name);

        $filtered = $this->actingAs($this->admin)->get('/admin/audit-logs?action=payment_recorded');
        $filtered->assertOk();
        $filtered->assertViewHas('logs', function ($logs) {
            return $logs->every(fn (AuditLog $log) => $log->action === 'payment_recorded');
        });
    }
}
