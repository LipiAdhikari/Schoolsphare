<?php

namespace Tests\Feature;

use App\Models\AcademicYear;
use App\Models\AuditLog;
use App\Models\ClassSection;
use App\Models\Enrollment;
use App\Models\FeeInvoice;
use App\Models\FeeType;
use App\Models\Guardian;
use App\Models\Payment;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeeAndPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $teacher;
    protected User $studentUser;
    protected User $otherStudentUser;
    protected User $parentUser;
    protected AcademicYear $year;
    protected Student $student;
    protected Student $otherStudent;
    protected FeeType $tuition;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->teacher = User::factory()->teacher()->create();
        $this->studentUser = User::factory()->create(['role' => 'student']);
        $this->otherStudentUser = User::factory()->create(['role' => 'student']);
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

        $this->student = Student::create([
            'user_id' => $this->studentUser->id,
            'admission_number' => 'STU-FEE-01',
            'first_name' => 'Alexander',
            'last_name' => 'Hayes',
            'gender' => 'male',
            'date_of_birth' => '2010-05-14',
            'admission_date' => '2026-04-01',
            'status' => 'active',
        ]);

        $this->otherStudent = Student::create([
            'user_id' => $this->otherStudentUser->id,
            'admission_number' => 'STU-FEE-02',
            'first_name' => 'Emily',
            'last_name' => 'Chen',
            'gender' => 'female',
            'date_of_birth' => '2010-09-20',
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

        Enrollment::create([
            'student_id' => $this->otherStudentUser->id,
            'academic_year_id' => $this->year->id,
            'class_section_id' => $section->id,
            'roll_number' => '10A-02',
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

        $this->tuition = FeeType::create([
            'name' => 'Tuition Fee',
            'code' => 'TUITION',
            'description' => 'Term tuition.',
            'is_active' => true,
        ]);
    }

    /**
     * Create an invoice through the admin HTTP endpoint so server-side totals run.
     *
     * @param  array<int, array{amount: float, description?: string}>  $items
     */
    private function createInvoice(array $items, ?Student $student = null, array $overrides = []): FeeInvoice
    {
        $student ??= $this->student;

        $lines = array_map(fn (array $item) => [
            'fee_type_id' => $this->tuition->id,
            'description' => $item['description'] ?? null,
            'amount' => $item['amount'],
        ], $items);

        $response = $this->actingAs($this->admin)->post('/admin/invoices', array_merge([
            'student_id' => $student->id,
            'academic_year_id' => $this->year->id,
            'issue_date' => '2026-04-01',
            'due_date' => now()->addDays(30)->toDateString(),
            'items' => $lines,
        ], $overrides));

        $response->assertRedirect();

        return FeeInvoice::query()->latest('id')->firstOrFail();
    }

    public function test_invoice_totals_are_calculated_server_side_from_items(): void
    {
        // A client-supplied total_amount must be ignored entirely.
        $invoice = $this->createInvoice(
            [
                ['amount' => 1000.00, 'description' => 'Tuition'],
                ['amount' => 250.75, 'description' => 'Lab'],
            ],
            null,
            ['total_amount' => 1.00, 'paid_amount' => 999.00, 'status' => 'paid']
        );

        $this->assertEqualsWithDelta(1250.75, (float) $invoice->total_amount, 0.001);
        $this->assertEqualsWithDelta(0.0, (float) $invoice->paid_amount, 0.001);
        $this->assertSame('unpaid', $invoice->status);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'created',
            'auditable_type' => FeeInvoice::class,
            'auditable_id' => $invoice->id,
        ]);
    }

    public function test_partial_payment_updates_balance_and_status(): void
    {
        $invoice = $this->createInvoice([['amount' => 1000.00]]);

        $response = $this->actingAs($this->admin)->post("/admin/invoices/{$invoice->id}/payments", [
            'amount' => 400.00,
            'payment_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ]);

        $response->assertRedirect("/admin/invoices/{$invoice->id}");

        $invoice->refresh();
        $this->assertEqualsWithDelta(400.0, (float) $invoice->paid_amount, 0.001);
        $this->assertEqualsWithDelta(600.0, $invoice->balance, 0.001);
        $this->assertSame('partially_paid', $invoice->status);

        $this->assertDatabaseHas('payments', [
            'fee_invoice_id' => $invoice->id,
            'amount' => 400.00,
        ]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'payment_recorded']);
    }

    public function test_overpayment_is_rejected(): void
    {
        $invoice = $this->createInvoice([['amount' => 500.00]]);

        $response = $this->actingAs($this->admin)->post("/admin/invoices/{$invoice->id}/payments", [
            'amount' => 500.01,
            'payment_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ]);

        $response->assertSessionHasErrors('amount');

        $invoice->refresh();
        $this->assertEqualsWithDelta(0.0, (float) $invoice->paid_amount, 0.001);
        $this->assertSame('unpaid', $invoice->status);
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_reversing_payment_restores_balance_and_preserves_history(): void
    {
        $invoice = $this->createInvoice([['amount' => 1000.00]]);

        $this->actingAs($this->admin)->post("/admin/invoices/{$invoice->id}/payments", [
            'amount' => 500.00,
            'payment_date' => now()->toDateString(),
            'payment_method' => 'bank_transfer',
        ]);

        $payment = Payment::query()->firstOrFail();

        $this->actingAs($this->admin)
            ->patch("/admin/payments/{$payment->id}/reverse")
            ->assertRedirect("/admin/invoices/{$invoice->id}");

        $payment->refresh();
        $invoice->refresh();

        $this->assertNotNull($payment->reversed_at);
        $this->assertEqualsWithDelta(0.0, (float) $invoice->paid_amount, 0.001);
        $this->assertSame('unpaid', $invoice->status);

        // The payment row is retained for the audit trail rather than deleted.
        $this->assertDatabaseHas('payments', ['id' => $payment->id]);
        $this->assertDatabaseHas('audit_logs', ['action' => 'payment_reversed']);
    }

    public function test_unauthorized_roles_cannot_modify_finances(): void
    {
        $invoice = $this->createInvoice([['amount' => 1000.00]]);

        foreach ([$this->teacher, $this->studentUser, $this->parentUser] as $user) {
            $this->actingAs($user)->post('/admin/invoices', [
                'student_id' => $this->student->id,
                'academic_year_id' => $this->year->id,
                'issue_date' => '2026-04-01',
                'due_date' => '2026-04-30',
                'items' => [
                    ['fee_type_id' => $this->tuition->id, 'amount' => 10],
                ],
            ])->assertStatus(403);

            $this->actingAs($user)->post("/admin/invoices/{$invoice->id}/payments", [
                'amount' => 10,
                'payment_date' => now()->toDateString(),
                'payment_method' => 'cash',
            ])->assertStatus(403);
        }

        $this->assertDatabaseCount('payments', 0);
    }

    public function test_student_can_only_view_own_invoices(): void
    {
        $ownInvoice = $this->createInvoice([['amount' => 100.00]]);
        $otherInvoice = $this->createInvoice([['amount' => 200.00]], $this->otherStudent);

        $this->actingAs($this->studentUser)->get('/student/fees')->assertOk();
        $this->actingAs($this->studentUser)
            ->get("/student/fees/{$ownInvoice->id}")
            ->assertOk()
            ->assertSee($ownInvoice->invoice_number);

        $this->actingAs($this->studentUser)
            ->get("/student/fees/{$otherInvoice->id}")
            ->assertStatus(403);
    }

    public function test_parent_can_only_view_linked_children_invoices(): void
    {
        $childInvoice = $this->createInvoice([['amount' => 100.00]]);
        $unrelatedInvoice = $this->createInvoice([['amount' => 200.00]], $this->otherStudent);

        $this->actingAs($this->parentUser)->get('/parent/fees')->assertOk();

        $this->actingAs($this->parentUser)
            ->get("/parent/students/{$this->student->id}/fees/{$childInvoice->id}")
            ->assertOk()
            ->assertSee($childInvoice->invoice_number);

        // Mismatched child/invoice pair is forbidden.
        $this->actingAs($this->parentUser)
            ->get("/parent/students/{$this->otherStudent->id}/fees/{$unrelatedInvoice->id}")
            ->assertStatus(403);
    }

    public function test_cancelled_invoice_keeps_records_and_blocks_payments(): void
    {
        $invoice = $this->createInvoice([['amount' => 300.00]]);

        $this->actingAs($this->admin)
            ->patch("/admin/invoices/{$invoice->id}/cancel")
            ->assertRedirect("/admin/invoices/{$invoice->id}");

        $invoice->refresh();
        $this->assertSame('cancelled', $invoice->status);
        $this->assertDatabaseHas('fee_invoices', ['id' => $invoice->id, 'status' => 'cancelled']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'status_changed']);

        $this->actingAs($this->admin)->post("/admin/invoices/{$invoice->id}/payments", [
            'amount' => 10,
            'payment_date' => now()->toDateString(),
            'payment_method' => 'cash',
        ])->assertSessionHasErrors('amount');

        $this->assertDatabaseCount('payments', 0);
    }
}
